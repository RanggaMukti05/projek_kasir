<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananSelesai extends Model
{
    // Nama tabel di database (sesuai migration Anda)
    protected $table = 'pesananselesai';

    // Nama Primary Key (sesuai migration Anda)
    protected $primaryKey = 'no_pesananselesai';

    // DAFTARKAN KOLOM DI BAWAH INI
    protected $fillable = [
        'no_transaksi',
        'id_admin',
        'tanggal_selesai'
    ];
}