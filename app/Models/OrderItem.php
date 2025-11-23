<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'variant_size_id',   // <--- TAMBAHAN
        'deskripsi_varian',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Opsional helper untuk mengambil teks size/warna dari deskripsi_varian.
     * Atau nanti bisa bikin relasi dinamis ke VariantSize / DefaultProductSize.
     */
}
