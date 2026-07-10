<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductStockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Ambil data produk, urutkan dari stok yang paling sedikit (kritis) ke yang paling banyak
        $products = Product::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })
        ->orderBy('stock', 'asc')
        ->paginate(20);

        return view('admin.stocks.index', compact('products', 'search'));
    }

    public function addStock(Request $request, $id)
    {
        $request->validate([
            'added_stock' => 'required|numeric|min:1'
        ]);

        $product = Product::findOrFail($id);

        // Tambahkan stok lama dengan stok yang baru masuk
        $product->stock = $product->stock + $request->added_stock;

        // Opsional: Jika Anda punya fitur update masa kedaluwarsa saat restock
        if ($request->filled('expiry_date')) {
            $product->expiry_date = $request->expiry_date;
        }

        $product->save();

        return back()->with('success', 'Stok untuk ' . $product->name . ' berhasil ditambahkan sebanyak ' . $request->added_stock . ' item!');
    }
}
