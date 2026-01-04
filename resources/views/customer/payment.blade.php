@extends('layouts.customer')

@section('title', 'Pembayaran')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mb-0">
                        <i class="bi bi-credit-card"></i> Pembayaran
                    </h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <h5>Nomor Pesanan:</h5>
                        <h2 class="text-primary" id="order-number">{{ $no_pesanan }}</h2>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 
                        Silakan scan QR Code untuk melakukan pembayaran
                    </div>
                    
                    <!-- Midtrans Snap will be loaded here -->
                    <div id="snap-container"></div>
                    
                    <button class="btn btn-primary btn-lg mt-4" id="pay-button">
                        <i class="bi bi-qr-code"></i> Tampilkan QR Code
                    </button>
                    
                    <div class="mt-4">
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
$(document).ready(function() {
    const snapToken = '{{ $snap_token }}';
    const noTransaksi = '{{ $no_transaksi }}';
    
    $('#pay-button').click(function() {
        snap.pay(snapToken, {
            onSuccess: function(result) {
                console.log('Payment success:', result);
                
                // Clear cart
                localStorage.removeItem('cart');
                
                // Redirect to success page
                window.location.href = `/order/status/${noTransaksi}?status=success`;
            },
            onPending: function(result) {
                console.log('Payment pending:', result);
                window.location.href = `/order/status/${noTransaksi}?status=pending`;
            },
            onError: function(result) {
                console.log('Payment error:', result);
                alert('Pembayaran gagal! Silakan coba lagi.');
            },
            onClose: function() {
                alert('Anda menutup popup pembayaran sebelum menyelesaikan pembayaran');
            }
        });
    });
});
</script>
@endpush