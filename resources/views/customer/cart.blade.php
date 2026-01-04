@extends('layouts.customer')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="bi bi-cart"></i> Keranjang Belanja
            </h2>
        </div>
    </div>

    <div class="row">
        <!-- Cart Items -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div id="cart-items">
                        <!-- Cart items will be loaded here by JavaScript -->
                    </div>
                    
                    <div id="empty-cart" style="display: none;">
                        <div class="text-center py-5">
                            <i class="bi bi-cart-x" style="font-size: 80px; color: #ccc;"></i>
                            <h4 class="mt-3">Keranjang Kosong</h4>
                            <p class="text-muted">Belum ada item di keranjang Anda</p>
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-primary">
                                <i class="bi bi-arrow-left"></i> Kembali ke Menu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Ringkasan Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Item:</span>
                        <strong id="total-items">0</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Subtotal:</span>
                        <strong id="subtotal">Rp 0</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <h5>Total:</h5>
                        <h5 class="text-primary" id="total">Rp 0</h5>
                    </div>
                    
                    <button class="btn btn-primary w-100" id="checkout-btn" disabled>
                        <i class="bi bi-credit-card"></i> Checkout
                    </button>
                    
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Tambah Menu
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Informasi Pemesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="checkout-form">
                    <div class="mb-3">
                        <label class="form-label">Nama Pemesan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_pemesan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tipe Pesanan <span class="text-danger">*</span></label>
                        <select class="form-select" id="tipe_pesanan" required>
                            <option value="">-- Pilih Tipe --</option>
                            <option value="dine_in">Dine In</option>
                            <option value="take_away">Take Away</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <strong>Total Pembayaran:</strong>
                        <h4 class="mb-0 text-primary" id="modal-total">Rp 0</h4>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="process-checkout">
                    <i class="bi bi-check-circle"></i> Proses Pembayaran
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = JSON.parse(localStorage.getItem('cart')) || [];

function formatRupiah(number) {
    return 'Rp ' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function renderCart() {
    const cartContainer = $('#cart-items');
    cartContainer.empty();
    
    if(cart.length === 0) {
        $('#empty-cart').show();
        $('#checkout-btn').prop('disabled', true);
        cartContainer.parent().hide();
        return;
    }
    
    $('#empty-cart').hide();
    cartContainer.parent().show();
    $('#checkout-btn').prop('disabled', false);
    
    let totalItems = 0;
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.qty;
        totalItems += item.qty;
        subtotal += itemTotal;
        
        const imageSrc = item.image ? `/storage/${item.image}` : 'https://via.placeholder.com/100';
        
        cartContainer.append(`
            <div class="row align-items-center mb-3 pb-3 border-bottom">
                <div class="col-md-2">
                    <img src="${imageSrc}" class="img-fluid rounded" alt="${item.name}">
                </div>
                <div class="col-md-4">
                    <h6 class="mb-1">${item.name}</h6>
                    <small class="text-muted">${item.id}</small>
                </div>
                <div class="col-md-3">
                    <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary qty-decrease" data-index="${index}">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" class="form-control text-center" value="${item.qty}" readonly>
                        <button class="btn btn-outline-secondary qty-increase" data-index="${index}">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <small class="text-muted">${formatRupiah(item.price)}</small>
                </div>
                <div class="col-md-2 text-end">
                    <strong>${formatRupiah(itemTotal)}</strong>
                </div>
                <div class="col-md-1 text-end">
                    <button class="btn btn-sm btn-danger remove-item" data-index="${index}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `);
    });
    
    $('#total-items').text(totalItems);
    $('#subtotal').text(formatRupiah(subtotal));
    $('#total').text(formatRupiah(subtotal));
    $('#modal-total').text(formatRupiah(subtotal));
    $('#cart-count').text(totalItems);
}

// Quantity controls
$(document).on('click', '.qty-increase', function() {
    const index = $(this).data('index');
    cart[index].qty++;
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
});

$(document).on('click', '.qty-decrease', function() {
    const index = $(this).data('index');
    if(cart[index].qty > 1) {
        cart[index].qty--;
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }
});

// Remove item
$(document).on('click', '.remove-item', function() {
    const index = $(this).data('index');
    if(confirm('Hapus item dari keranjang?')) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    }
});

// Checkout button
$('#checkout-btn').click(function() {
    $('#checkoutModal').modal('show');
});

// Process checkout
$('#process-checkout').click(function() {
    const nama = $('#nama_pemesan').val();
    const tipe = $('#tipe_pesanan').val();
    
    if(!nama || !tipe) {
        alert('Mohon lengkapi semua data!');
        return;
    }
    
    // Prepare data
    const orderData = {
        nama_pemesan: nama,
        tipe_pesanan: tipe,
        items: cart.map(item => ({
            kd_menu: item.id,
            qty: item.qty
        }))
    };
    
    // Show loading
    $(this).prop('disabled', true).html('<i class="bi bi-hourglass-split"></i> Processing...');
    
    // Send to backend
    $.ajax({
        url: '{{ route("order.checkout") }}',
        method: 'POST',
        data: JSON.stringify(orderData),
        contentType: 'application/json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if(response.success) {
                // Redirect to payment page
                window.location.href = `/order/payment/${response.snap_token}/${response.no_transaksi}`;
            } else {
                alert('Terjadi kesalahan: ' + response.message);
                $('#process-checkout').prop('disabled', false).html('<i class="bi bi-check-circle"></i> Proses Pembayaran');
            }
        },
        error: function(xhr) {
    // Ini akan memunculkan pesan error asli dari Laravel/Midtrans
    console.log(xhr.responseText); 
    alert('Terjadi kesalahan: ' + xhr.responseJSON.message);
    $('#process-checkout').prop('disabled', false).html('...');
}
    });
});

// Initialize
$(document).ready(function() {
    renderCart();
});
</script>
@endpush