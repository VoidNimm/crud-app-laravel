<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class items extends Model
{

    protected $table = 'produk';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'image',
    ];
}
