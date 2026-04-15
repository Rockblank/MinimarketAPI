<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * List: Menampilkan semua stok barang di minimarket.
     */
    public function index()
    {
        $products = Product::all();
        return response()->json([
            'status' => 'success',
            'data' => $products
        ], 200);
    }

    /**
     * Create: Menambah barang baru ke rak.
     */
    public function store(Request $request)
    {
        // Validasi agar Scramble otomatis nampilin kolom 'required'
        $validated = $request->validate([
            'name' => 'required|string|max:125',
            'category' => 'required|string',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Barang berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    /**
     * Show: Melihat detail satu barang spesifik.
     */
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Barang tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $product
        ], 200);
    }

    /**
     * Update: Mengubah data barang (misal: update harga atau stok).
     */
    public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Barang tidak ditemukan!'], 404);
    }

    // Validasi data yang masuk (pake 'sometimes' biar ga wajib diisi semua)
    $validated = $request->validate([
        'name'     => 'sometimes|string',
        'category' => 'sometimes|string',
        'price'    => 'sometimes|integer',
        'stock'    => 'sometimes|integer',
    ]);

    // Laravel pinter, dia cuma bakal update kolom yang ada di $validated aja
    $product->update($validated);

    return response()->json([
        'status' => 'success',
        'message' => 'Data barang berhasil diupdate',
        'data' => $product
    ], 200);
}

    /**
     * Delete: Menghapus barang dari sistem.
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Barang tidak ditemukan!'], 404);
        }

        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Barang dihapus dari sistem'
        ], 200);
    }
}
