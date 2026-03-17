<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Mulai query
        $query = Product::with('category');

        // Jika ada pencarian nama (?name=sepatu)
        if ($request->has('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Pagination (5 data per halaman)
        $products = $query->latest()->paginate(5);

        return response()->json($products, 200);
    }

    public function store(Request $request)
    {
        // 1. Validasi inputan (biar aman dari error 500 kalau ada yang kosong)
        $validator = Validator::make($request->all(), [
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'description' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Proses Upload Gambar
        $image = $request->file('image');
        
        // AMBIL NAMANYA DULU dan simpan ke variabel $imageName
        $imageName = $image->hashName(); 
        
        // BARU DIPINDAH filenya pakai nama yang sudah disimpan tadi
        $image->move(storage_path('app/public/products'), $imageName);

        // 3. Simpan ke Database
        $product = Product::create([
            'image'       => $imageName, // Panggil variabel $imageName di sini
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'description' => $request->description
        ]);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan!',
            'data'    => $product
        ], 201);
    }

    
    // ... (Implementasikan Show, Update, Destroy mirip dengan CategoryController)
}