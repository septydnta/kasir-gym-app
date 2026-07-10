<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Wajib ditambahkan untuk mengelola file

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy("created_at", "desc")->get();
        return view("admin.products.index", compact("products"));
    }

    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "type" => "required|in:makanan,minuman",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "expiry_date" => "nullable|date",
            "image" => "nullable|image|mimes:jpeg,png,jpg,webp|max:2048", // Validasi foto maks 2MB
        ]);

        $imagePath = null;
        if ($request->hasFile("image")) {
            $imagePath = $request->file("image")->store("products", "public");
        }

        Product::create([
            "name" => $request->name,
            "image" => $imagePath,
            "type" => $request->type,
            "price" => $request->price,
            "stock" => $request->stock,
            "expiry_date" => $request->expiry_date,
        ]);

        return back()->with(
            "success",
            "Produk beserta foto berhasil ditambahkan!",
        );
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "type" => "required|in:makanan,minuman",
            "price" => "required|numeric|min:0",
            "stock" => "required|integer|min:0",
            "expiry_date" => "nullable|date",
            "image" => "nullable|image|mimes:jpeg,png,jpg,webp|max:2048",
        ]);

        $imagePath = $product->image; // Simpan path lama

        // Jika admin mengunggah foto baru
        if ($request->hasFile("image")) {
            // Hapus foto lama jika ada
            if (
                $product->image &&
                Storage::disk("public")->exists($product->image)
            ) {
                Storage::disk("public")->delete($product->image);
            }
            // Simpan foto baru
            $imagePath = $request->file("image")->store("products", "public");
        }

        $product->update([
            "name" => $request->name,
            "image" => $imagePath,
            "type" => $request->type,
            "price" => $request->price,
            "stock" => $request->stock,
            "expiry_date" => $request->expiry_date,
        ]);

        return back()->with("success", "Data produk berhasil diperbarui!");
    }

    public function destroy(Product $product)
    {
        // Hapus foto fisiknya dari folder storage
        if (
            $product->image &&
            Storage::disk("public")->exists($product->image)
        ) {
            Storage::disk("public")->delete($product->image);
        }

        $product->delete();
        return back()->with("success", "Produk berhasil dihapus!");
    }
}
