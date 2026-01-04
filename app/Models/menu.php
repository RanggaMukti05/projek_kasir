<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
    protected $table = 'menu';

    protected $primaryKey = 'kd_menu';

    protected $fillable = [
        'nama_menu',
        'harga',
        'jenis_menu',
        'image'
    ];

    protected $casts = [
    'harga' => 'integer',
    ];
}
