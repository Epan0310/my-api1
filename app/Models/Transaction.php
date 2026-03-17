<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Kolom apa saja yang boleh diisi lewat API
    protected $fillable = [
        'user_id',
        'product_id',
        'type',
        'quantity',
    ];

    // Relasi: Transaksi ini milik 1 User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Transaksi ini milik 1 Product (Barang)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}