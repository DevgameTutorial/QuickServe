<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderCart extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model
     *
     * @var string
     */
    protected $table = 'order_cart';

    /**
     * Atribut yang dapat diisi secara massal
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'menu_item_id',
        'quantity',
        'notes',
    ];

    /**
     * Mendapatkan pengguna yang memiliki item keranjang ini
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mendapatkan item menu yang ada dalam keranjang
     */
    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
