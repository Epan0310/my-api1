<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product; // Pastikan model Product dipanggil
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi inputan dari Postman
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'type'       => 'required|in:pinjam,kembali',
            'quantity'   => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Cari barang yang mau dipinjam/dikembalikan
        $product = Product::find($request->product_id);

        // 3. Logika Pinjam / Kembali
        if ($request->type == 'pinjam') {
            // Cek apakah stoknya cukup?
            if ($product->stock < $request->quantity) {
                return response()->json([
                    'message' => 'Stok barang tidak mencukupi!',
                    'sisa_stok' => $product->stock
                ], 400);
            }
            // Kurangi stok karena dipinjam
            $product->stock -= $request->quantity;
        } else {
            // Tambah stok karena dikembalikan
            $product->stock += $request->quantity;
        }

        // Simpan sisa stok terbaru ke database
        $product->save();

        // 4. Catat ke tabel transactions
        $transaction = Transaction::create([
            'user_id'    => auth()->id(), // Ambil ID user dari token login
            'product_id' => $request->product_id,
            'type'       => $request->type,
            'quantity'   => $request->quantity,
        ]);

        return response()->json([
            'message' => 'Transaksi berhasil dicatat!',
            'data'    => $transaction
        ], 201);
    }
}