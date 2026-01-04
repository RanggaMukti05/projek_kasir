<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'no_transaksi';

    protected $fillable = [
        'nama_pemesan',
        'no_pesanan',
        'tanggal',
        'tipe_pesanan',
        'total'
    ];

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'no_transaksi', 'no_transaksi');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'no_transaksi', 'no_transaksi');
    }

    protected $casts = [
    'tanggal' => 'datetime',
    'total'   => 'integer', // Karena (15,0) tidak punya desimal, integer lebih praktis
    ];

    public function pesananSelesai()
    {
        // Parameter: (ModelTujuan, ForeignKeyTujuan, LocalKey)
        return $this->hasOne(PesananSelesai::class, 'no_transaksi', 'no_transaksi');
    }
}
