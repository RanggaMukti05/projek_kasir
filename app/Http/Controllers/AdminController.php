<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use App\Models\PesananSelesai;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $orders = Transaksi::with(['pembayaran', 'detailTransaksi.menu'])
            ->whereHas('pembayaran', function($query) {
                $query->where('status', 'success'); // Hanya yang sudah lunas
            })
            ->whereDoesntHave('pesananSelesai') // HANYA tampilkan jika TIDAK ADA di tabel pesananselesai
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('orders'));
    }

    public function selesaikan($id)
    {
        \App\Models\PesananSelesai::create([
            'no_transaksi' => $id,
            'id_admin' => 1, 
            'tanggal_selesai' => now(),
        ]);

        // Mengirim pesan sukses dan merefresh halaman
        return redirect()->back()->with('success', 'Pesanan telah diselesaikan dan dipindahkan ke riwayat.');
    }
}