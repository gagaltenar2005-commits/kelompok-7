<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = [
        'nama_pembeli',
        'alamat',
        'no_hp',
        'total_harga'
    ];
}
