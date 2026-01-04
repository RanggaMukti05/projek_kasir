@extends('layouts.customer')

@section('title', 'Status Pesanan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            @if(request('status') == 'success')
            <!-- Success State -->
            <div class="card border-success">
                <div class="card-body text-center py-5">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 80px;"></i>
                    <h2 class="mt-3 text-success">Pembayaran Berhasil!</h2>
                    <p class="text-muted">Pesanan Anda sedang diproses</p>
                </div>
            </div>
            @elseif(request('status') == 'pending')
            <!-- Pending State -->
            <div class="card border-warning">
                <div class="card-body text-center py-5">
                    <i class="bi bi-hourglass-split text-warning" style="font-size: 80px;"></i>
                    <h2 class="mt-3 text-warning">Menunggu Pembayaran</h2>
                    <p class="text-muted">Silakan selesaikan pembayaran Anda</p>
                </div>
            </div>
            @else
            <!-- Default State -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Detail Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Nomor Pesanan:</strong>
                            <h3 class="text-primary">{{ $transaksi->no_pesanan }}</h3>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <strong>Status:</strong>
                            @if($transaksi->pembayaran->status == 'success')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($transaksi->pembayaran->status == 'pending')
                                <span class="badge bg-warning">Menunggu</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Nama Pemesan:</strong></p>
                            <p>{{ $transaksi->nama_pemesan }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Tipe Pesanan:</strong></p>
                            <p>{{ $transaksi->tipe_pesanan }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Tanggal:</strong></p>
                            <p>{{ $transaksi->tanggal->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h6 class="mb-3">Item Pesanan:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Menu</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksi->detailTransaksi as $detail)
                                <tr>
                                    <td>{{ $detail->menu->nama_menu }}</td>
                                    <td class="text-center">{{ $detail->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th class="text-end text-primary">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            @endif
            
            <div class="text-center mt-4">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-house"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection