<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detailtransaksi extends Model
{
    protected $table = 'detailtransaksi';
    protected $primaryKey = 'no_detailtransaksi';

    protected $fillable = [
        'no_transaksi',
        'kd_menu',
        'qty',
        'harga',
        'subtotal'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'kd_menu', 'kd_menu');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'no_transaksi', 'no_transaksi');
    }

    protected $casts = [
    'harga'    => 'integer',
    'qty'      => 'integer',
    'subtotal' => 'integer',
    ];
}
