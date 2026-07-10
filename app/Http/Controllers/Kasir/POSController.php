<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\MembershipPackage;
use App\Models\Product; // Tambahkan Model Product
use App\Models\Transaction;
use App\Models\MembershipTransaction;
use App\Models\Shift;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        // Pastikan shift masih buka
        $activeShift = Shift::where("cashier_id", Auth::id())
            ->where("status", "open")
            ->first();
        if (!$activeShift) {
            return redirect()
                ->route("kasir.dashboard")
                ->with("error", "Silakan buka shift terlebih dahulu!");
        }

        $members = Member::orderBy("created_at", "desc")->get();
        $packages = MembershipPackage::all();
        // Ambil produk yang stoknya masih ada
        $products = Product::where("stock", ">", 0)->get();
        $loyaltyPromoPrices = config('gym.loyalty_promo_prices', []);

        return view(
            "kasir.pos.index",
            compact("members", "packages", "products", "loyaltyPromoPrices"),
        );
    }

    public function storeMembership(Request $request)
    {
        if ($request->has('cash_received')) {
            $request->merge([
                'cash_received' => str_replace('.', '', $request->cash_received)
            ]);
        }
        if ($request->has('discount')) {
            $request->merge([
                'discount' => str_replace('.', '', $request->discount)
            ]);
        }

        $package = MembershipPackage::findOrFail($request->package_id);
        $isHarian = ($package->category === 'harian');

        // Cek apakah ini pendaftaran harian yang masih pending di session
        $isPendingHarian = ($request->member_id === 'pending_harian' || session()->has('pending_harian_member'));

        $validationRules = [
            "package_id" => "required|exists:membership_packages,id",
            "payment_method" => "required|in:Tunai,Qris,Transfer",
            "cash_received" => "required_if:payment_method,Tunai|numeric|nullable",
            "discount" => "nullable|numeric|min:0",
        ];

        // Jika bukan harian dan bukan pending harian, wajib pilih member
        if (!$isHarian && !$isPendingHarian) {
            $validationRules["member_id"] = "required|exists:members,id";
        } else {
            $validationRules["member_id"] = "nullable";
        }

        $request->validate($validationRules);

        $member = null;
        if (!$isPendingHarian && $request->member_id && $request->member_id !== 'pending_harian') {
            $member = Member::find($request->member_id);
        }

        $basePrice = $package->is_promo_active
            ? $package->promo_price
            : $package->price;

        $finalPrice = $basePrice;
        $isLoyaltyClaim = false;

        // Apply loyalty discount if eligible:
        // Monthly member: every 4 renewals → promo price
        if ($member && str_starts_with($member->member_code, 'MEM-') && $package->duration_days > 1) {
            if ($member->renewal_count > 0 && $member->renewal_count % 4 === 0) {
                $loyaltyPromoPrices = config('gym.loyalty_promo_prices', []);
                if (isset($loyaltyPromoPrices[$package->id])) {
                    $finalPrice = $loyaltyPromoPrices[$package->id];
                    $isLoyaltyClaim = true;
                }
            }
        }

        // Daily member (HRN-): every 10 visits → 1 free visit
        if ($isHarian && $member && str_starts_with($member->member_code, 'HRN-')) {
            if ($member->daily_visit_count > 0 && $member->daily_visit_count % 10 === 0) {
                $finalPrice = 0;
                $isLoyaltyClaim = true;
            }
        }

        // Apply manual discount (only on top of non-loyalty price; loyalty=0 stays 0)
        $manualDiscount = $request->discount ? (int)$request->discount : 0;
        $finalPrice = max(0, $finalPrice - $manualDiscount);

        if (
            $request->payment_method === "Tunai" &&
            $request->cash_received < $finalPrice
        ) {
            return back()->with(
                "error",
                "Uang tunai yang diterima kurang dari total pembayaran!",
            );
        }

        DB::beginTransaction();
        try {
            // Jika ada pending harian, simpan data ke database agar tercatat di Admin
            if ($isPendingHarian && session()->has('pending_harian_member')) {
                $pending = session('pending_harian_member');
                
                // Cari data member harian terakhir
                $lastHarian = Member::where("member_code", "like", "HRN-%")
                    ->orderBy("id", "desc")
                    ->first();

                if ($lastHarian) {
                    $lastNumber = (int) substr($lastHarian->member_code, 4);
                    $newNumber = $lastNumber + 1;
                } else {
                    $newNumber = 1;
                }

                $memberCode = "HRN-" . str_pad($newNumber, 4, "0", STR_PAD_LEFT);

                while (Member::where("member_code", $memberCode)->exists()) {
                    $newNumber++;
                    $memberCode = "HRN-" . str_pad($newNumber, 4, "0", STR_PAD_LEFT);
                }

                $member = Member::create([
                    "name" => $pending['name'],
                    "instagram" => "-",
                    "member_code" => $memberCode,
                    "age" => 0,
                    "status" => "tidak aktif", // Harian tidak dihitung sebagai member aktif
                    "daily_visit_count" => 1,
                ]);

                // SESUAI PERMINTAAN: Harian tetap tercatat di data member admin,
                // tetapi TIDAK memiliki detail kunjungan (tabel attendances).
                // Maka kita tidak memanggil Attendance::create() di sini.
            }

            // Hapus pendaftaran sementara dari session jika transaksi berhasil (baik Harian maupun Bulanan)
            if (session()->has('pending_harian_member')) {
                session()->forget('pending_harian_member');
            }

            $transaction = Transaction::create([
                "cashier_id" => Auth::id(),
                "member_id" => $member ? $member->id : null,
                "package_id" => $package->id,
                "transaction_type" => "membership",
                "total_amount" => $finalPrice,
                "discount" => $manualDiscount,
                "payment_method" => $request->payment_method,
                "cash_received" =>
                    $request->payment_method === "Tunai"
                        ? $request->cash_received
                        : null,
            ]);

            // ONLY create MembershipTransaction if NOT Harian
            if (!$isHarian) {
                // Cek apakah ini perpanjangan (sudah pernah memiliki transaksi membership sebelumnya)
                $isRenewal = MembershipTransaction::where('member_id', $member->id)->exists();

                $activeFrom = Carbon::now();
                $lastTx = MembershipTransaction::where('member_id', $member->id)
                    ->orderBy('active_until', 'desc')
                    ->first();

                if ($lastTx && Carbon::parse($lastTx->active_until)->isFuture()) {
                    $activeFrom = Carbon::parse($lastTx->active_until)->addDay()->startOfDay();
                }

                $activeUntil = $activeFrom->copy()->addDays($package->duration_days);

                MembershipTransaction::create([
                    "transaction_id" => $transaction->id,
                    "member_id" => $member->id,
                    "package_id" => $package->id,
                    "amount_paid" => $finalPrice,
                    "active_from" => $activeFrom,
                    "active_until" => $activeUntil,
                    "is_loyalty_claim" => $isLoyaltyClaim,
                ]);

                if (str_starts_with($member->member_code, "MEM-") && $isRenewal) {
                    $member->increment("renewal_count");
                    
                    // Kembalikan status menjadi aktif jika sebelumnya nonaktif/grace period
                    if ($member->status !== 'aktif') {
                        $member->update(['status' => 'aktif']);
                    }
                }
            }

            DB::commit();
            $kembalian =
                $request->payment_method === "Tunai"
                    ? $request->cash_received - $finalPrice
                    : 0;
            
            $redirectRoute = ($member && !$isHarian) ? route("kasir.members.show", $member->id) : route("kasir.pos.index");
            
            return redirect()
                ->to($redirectRoute)
                ->with(
                    "success",
                    "Transaksi " . ($isHarian ? "Tiket Harian" : "Membership") . " berhasil diproses! Kembalian: Rp " .
                        number_format($kembalian, 0, ",", "."),
                );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                "error",
                "Terjadi kesalahan sistem: " . $e->getMessage(),
            );
        }
    }

    // FUNGSI BARU: Untuk memproses transaksi penjualan Produk F&B
    public function storeProduct(Request $request)
    {
        if ($request->has('cash_received')) {
            $request->merge([
                'cash_received' => str_replace('.', '', $request->cash_received)
            ]);
        }
        if ($request->has('discount')) {
            $request->merge([
                'discount' => str_replace('.', '', $request->discount)
            ]);
        }

        $request->validate([
            "products" => "required|array",
            "products.*" => "integer|min:0", // array berisi [id_produk => qty]
            "payment_method" => "required|in:Tunai,Qris,Transfer",
            "cash_received" =>
                "required_if:payment_method,Tunai|numeric|nullable",
            "discount" => "nullable|numeric|min:0",
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            $itemsToInsert = [];

            // Hitung total dan persiapkan data detail transaksi
            foreach ($request->products as $productId => $qty) {
                if ($qty > 0) {
                    $product = Product::findOrFail($productId);

                    // Cek ketersediaan stok ganda demi keamanan
                    if ($product->stock < $qty) {
                        throw new \Exception(
                            "Stok {$product->name} tidak mencukupi!",
                        );
                    }

                    $subtotal = $product->price * $qty;
                    $totalAmount += $subtotal;

                    $itemsToInsert[] = [
                        "product" => $product,
                        "qty" => $qty,
                        "subtotal" => $subtotal,
                    ];
                }
            }

            // Mencegah proses jika kasir menekan tombol tanpa memilih produk
            if ($totalAmount == 0) {
                return back()->with(
                    "error",
                    "Silakan pilih minimal 1 produk F&B terlebih dahulu!",
                );
            }

            // Apply manual discount
            $manualDiscount = $request->discount ? (int)$request->discount : 0;
            $finalTotalAmount = max(0, $totalAmount - $manualDiscount);

            // Validasi uang tunai
            if (
                $request->payment_method === "Tunai" &&
                $request->cash_received < $finalTotalAmount
            ) {
                return back()->with(
                    "error",
                    "Uang tunai kurang dari total pembayaran!",
                );
            }

            // 1. Buat Header Transaksi
            $transaction = Transaction::create([
                "cashier_id" => Auth::id(),
                "member_id" => $request->member_id, // Opsional (Boleh NULL jika pelanggan umum)
                "transaction_type" => "fnb",
                "total_amount" => $finalTotalAmount,
                "discount" => $manualDiscount,
                "payment_method" => $request->payment_method,
                "cash_received" =>
                    $request->payment_method === "Tunai"
                        ? $request->cash_received
                        : null,
            ]);

            // 2. Buat Detail Transaksi F&B & Kurangi Stok Produk
            foreach ($itemsToInsert as $item) {
                DB::table("fnb_transaction_details")->insert([
                    "transaction_id" => $transaction->id,
                    "product_id" => $item["product"]->id,
                    "quantity" => $item["qty"],
                    "price_at_transaction" => $item["product"]->price, // <--- INI BARIS YANG DITAMBAHKAN
                    "subtotal" => $item["subtotal"],
                    "created_at" => now(),
                    "updated_at" => now(),
                ]);

                // Kurangi stok di database
                $item["product"]->decrement("stock", $item["qty"]);
            }

            DB::commit();
            $kembalian =
                $request->payment_method === "Tunai"
                    ? $request->cash_received - $finalTotalAmount
                    : 0;
            return redirect()
                ->route("kasir.pos.index")
                ->with(
                    "success",
                    "Transaksi Penjualan F&B berhasil! Kembalian: Rp " .
                        number_format($kembalian, 0, ",", "."),
                );
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with(
                "error",
                "Transaksi Gagal: " . $e->getMessage(),
            );
        }
    }

    // FUNGSI LAMA (Dialihkan ke POS)
    public function harian(Request $request)
    {
        return redirect()->route('kasir.pos.index', ['tab' => 'membership', 'category' => 'harian']);
    }

    public function clearPendingHarian()
    {
        session()->forget('pending_harian_member');
        return redirect()->route('kasir.pos.index')->with('success', 'Pendaftaran sementara member harian telah dibatalkan.');
    }

    // Tambahkan di dalam class POSController
    public function searchMember(Request $request)
    {
        $query = $request->get("q");
        $members = \App\Models\Member::where("member_code", "like", "HRN-%")
            ->where(function ($q) use ($query) {
                $q->where("name", "like", "%{$query}%")
                    ->orWhere("member_code", "like", "%{$query}%")
                    ->orWhere("instagram", "like", "%{$query}%");
            })
            ->limit(10)
            ->get();

        return response()->json($members);
    }

    /**
     * Return member detail + last membership transaction as JSON (for AJAX).
     */
    public function getMemberDetail(Request $request)
    {
        $member = Member::with([
            'membershipTransactions' => function ($q) {
                $q->with('package')->orderBy('active_until', 'desc');
            }
        ])->find($request->get('member_id'));

        if (!$member) {
            return response()->json(['error' => 'Member tidak ditemukan'], 404);
        }

        $lastTx = $member->membershipTransactions->first();
        $isPackageActive = false;
        if ($lastTx) {
            $isPackageActive = Carbon::today()->lte(Carbon::parse($lastTx->active_until));
        }

        return response()->json([
            'id'           => $member->id,
            'name'         => $member->name,
            'member_code'  => $member->member_code,
            'instagram'    => $member->instagram,
            'status'       => $member->status,
            'renewal_count'=> $member->renewal_count,
            'last_package' => $lastTx ? [
                'package_name' => optional($lastTx->package)->name,
                'active_from'  => $lastTx->active_from,
                'active_until' => $lastTx->active_until,
                'amount_paid'  => $lastTx->amount_paid,
                'is_active'    => $isPackageActive,
            ] : null,
        ]);
    }
}