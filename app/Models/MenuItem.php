<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'category_id',
        'price',
        'discount_price',
        'description',
        'image',
        'additional_images',
        'is_available'
    ];

    /**
     * Casting atribut ke tipe data tertentu
     *
     * @var array
     */
    protected $casts = [
        'price' => 'integer',
        'discount_price' => 'integer',
        'is_available' => 'integer',
        'additional_images' => 'array'
    ];

    /**
     * Mendapatkan kategori menu
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Accessor untuk mengambil harga dalam format rupiah
     */
    public function getPriceFormattedAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
}
