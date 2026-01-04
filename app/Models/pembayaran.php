<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pembayaran extends Model
{
protected $table = 'pembayaran'; // Pastikan nama tabel di DB sesuai (pembayaran / pemabayaran)
    protected $primaryKey = 'no_pemabyaran';

    protected $fillable = [
        'no_transaksi',
        'total',
        'id_transaksi',
        'qr_url',
        'status',
        'paid_at'
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'no_transaksi', 'no_transaksi');
    }

    protected $casts = [
    'total'   => 'integer',
    'paid_at' => 'datetime',
    ];

}
