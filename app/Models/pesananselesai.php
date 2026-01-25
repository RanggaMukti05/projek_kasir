<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pesananselesai extends Model
{
    
    protected $table = 'pesananselesai';

    protected $primaryKey = 'no_pesananselesai';

    
    protected $fillable = [
        'no_transaksi',
        'id_admin',
        'tanggal_selesai'
    ];
}