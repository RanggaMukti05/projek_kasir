<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pesanan Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Admin Kasir</span>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Pesanan Masuk (Lunas)</h2>

        <div class="row">
            @forelse($orders as $order)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between">
                        <span>No: {{ $order->no_pesanan }}</span>
                        <span>{{ $order->created_at->format('H:i') }} WIB</span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $order->nama_pemesan }} ({{ $order->tipe_pesanan }})</h5>
                        <hr>
                        <table class="table table-sm table-borderless">
                            <thead>
                                <tr>
                                    <th>Menu</th>
                                    <th>Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->detailTransaksi as $detail)
                                <tr>
                                    <td>{{ $detail->menu->nama_menu }}</td>
                                    <td>x{{ $detail->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h4 class="text-primary mb-0">Total: Rp {{ number_format($order->total, 0, ',', '.') }}</h4>
                            <span class="badge bg-success">LUNAS</span>
                        </div>
                    </div>
                    <div class="card-footer d-grid">
                    <form action="{{ route('admin.selesaikan', $order->no_transaksi) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-success btn-sm w-100" 
                                onclick="return confirm('Selesaikan pesanan ini?')">
                            Selesaikan Pesanan
                        </button>
                    </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">Belum ada pesanan lunas hari ini.</div>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>