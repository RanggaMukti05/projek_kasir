<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Pembayaran;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'nama_pemesan' => 'required|string|max:255',
            'tipe_pesanan' => 'required|in:dine_in,take_away',
            'items' => 'required|array|min:1',
            'items.*.kd_menu' => 'required|exists:menu,kd_menu',
            'items.*.qty' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            // Generate nomor pesanan (001-999)
            $lastOrder = Transaksi::whereDate('created_at', today())
                                  ->orderBy('no_pesanan', 'desc')
                                  ->first();
            
            if ($lastOrder) {
                $lastNumber = intval($lastOrder->no_pesanan);
                $newNumber = $lastNumber >= 999 ? 1 : $lastNumber + 1;
            } else {
                $newNumber = 1;
            }
            
            $noPesanan = str_pad($newNumber, 3, '0', STR_PAD_LEFT);

            // Hitung total
            $total = 0;
            $orderItems = [];

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['kd_menu']);
                $subtotal = $menu->harga * $item['qty'];
                $total += $subtotal;

                $orderItems[] = [
                    'kd_menu' => $item['kd_menu'],
                    'qty' => $item['qty'],
                    'harga' => $menu->harga,
                    'subtotal' => $subtotal,
                    'nama_menu' => $menu->nama_menu
                ];
            }

            // Buat transaksi
            $transaksi = Transaksi::create([
                'nama_pemesan' => $request->nama_pemesan,
                'no_pesanan' => $noPesanan,
                'tanggal' => now(),
                'tipe_pesanan' => $request->tipe_pesanan,
                'total' => $total
            ]);

            // Buat detail transaksi
            foreach ($orderItems as $item) {
                DetailTransaksi::create([
                    'no_transaksi' => $transaksi->no_transaksi,
                    'kd_menu' => $item['kd_menu'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal']
                ]);
            }

            // Generate unique transaction ID untuk Midtrans
            $idTransaksi = 'TRX-' . $transaksi->no_transaksi . '-' . time();

            // Prepare Midtrans transaction
            $params = [
                'transaction_details' => [
                    'order_id' => $idTransaksi,
                    'gross_amount' => (int) $total,
                ],
                'customer_details' => [
                    'first_name' => $request->nama_pemesan,
                ],
                'item_details' => array_map(function($item) {
                    return [
                        'id' => $item['kd_menu'],
                        'price' => (int) $item['harga'],
                        'quantity' => $item['qty'],
                        'name' => $item['nama_menu']
                    ];
                }, $orderItems),
                'enabled_payments' => ['qris', 'gopay', 'shopeepay'],
            ];

            // Get Snap Token
            $snapToken = Snap::getSnapToken($params);

            // Simpan pembayaran
            Pembayaran::create([
                'no_transaksi' => $transaksi->no_transaksi,
                'total' => $total,
                'id_transaksi' => $idTransaksi,
                'qr_url' => null,
                'status' => 'pending'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'no_pesanan' => $noPesanan,
                'no_transaksi' => $transaksi->no_transaksi
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function payment($snap_token, $no_transaksi)
    {
        $transaksi = Transaksi::with(['pembayaran'])->findOrFail($no_transaksi);
        
        return view('customer.payment', [
            'snap_token' => $snap_token,
            'no_transaksi' => $no_transaksi,
            'no_pesanan' => $transaksi->no_pesanan
        ]);
    }

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed == $request->signature_key) {
            $pembayaran = Pembayaran::where('id_transaksi', $request->order_id)->first();

            if ($pembayaran) {
                if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
                    $pembayaran->update([
                        'status' => 'success',
                        'paid_at' => now(),
                        'qr_url' => $request->qr_string ?? null
                    ]);
                } elseif ($request->transaction_status == 'pending') {
                    $pembayaran->update(['status' => 'pending']);
                } else {
                    $pembayaran->update(['status' => 'failed']);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    public function status($no_transaksi)
    {
        $transaksi = Transaksi::with(['detailTransaksi.menu', 'pembayaran'])
                              ->findOrFail($no_transaksi);

        return view('customer.order-status', compact('transaksi'));
    }
}