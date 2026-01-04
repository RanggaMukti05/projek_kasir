@extends('layouts.customer')

@section('title', 'Menu Kami')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="text-center mb-4">Menu Kami</h2>
            
            <!-- Filter Jenis Menu -->
            <div class="btn-group d-flex justify-content-center mb-4" role="group">
                <button type="button" class="btn btn-outline-primary filter-btn active" data-filter="all">
                    Semua
                </button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Makanan">
                    Makanan
                </button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Minuman">
                    Minuman
                </button>
                <button type="button" class="btn btn-outline-primary filter-btn" data-filter="Snack">
                    Snack
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Grid -->
    <div class="row g-4" id="menu-container">
        @forelse($menu as $menu)
        <div class="col-md-6 col-lg-4 menu-item" data-category="{{ $menu->jenis_menu }}">
            <div class="card menu-card">
                @if($menu->image)
                <img src="{{ asset('storage/' . $menu->image) }}" class="card-img-top menu-image" alt="{{ $menu->nama_menu }}">
                @else
                <img src="https://via.placeholder.com/400x200?text=No+Image" class="card-img-top menu-image" alt="{{ $menu->nama_menu }}">
                @endif
                
                <div class="card-body">
                    <span class="badge bg-info mb-2">{{ $menu->jenis_menu }}</span>
                    <h5 class="card-title">{{ $menu->nama_menu }}</h5>
                    <p class="card-text text-muted">{{ $menu->kd_menu }}</p>
                    <h4 class="text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h4>
                    
                    <div class="qty-control mt-3">
                        <button class="btn btn-sm btn-outline-secondary qty-decrease" data-id="{{ $menu->kd_menu }}">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" class="form-control form-control-sm text-center qty-input" 
                               id="qty-{{ $menu->kd_menu }}" 
                               value="0" 
                               min="0" 
                               readonly
                               style="width: 60px;">
                        <button class="btn btn-sm btn-outline-secondary qty-increase" data-id="{{ $menu->kd_menu }}">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    
                    <button class="btn btn-primary w-100 mt-3 add-to-cart" 
                            data-id="{{ $menu->kd_menu }}"
                            data-name="{{ $menu->nama_menu }}"
                            data-price="{{ $menu->harga }}"
                            data-image="{{ $menu->image }}">
                        <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                Belum ada menu tersedia.
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Floating Cart Button -->
<div class="cart-badge">
    <a href="{{ route('customer.cart') }}" class="btn btn-primary cart-button position-relative">
        <i class="bi bi-cart"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cart-badge">
            0
        </span>
    </a>
</div>
@endsection

@push('scripts')
<script>
// Initialize cart from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Update cart display
function updateCartDisplay() {
    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    $('#cart-count').text(totalItems);
    $('#cart-badge').text(totalItems);
    
    // Update qty displays
    cart.forEach(item => {
        $(`#qty-${item.id}`).val(item.qty);
    });
}

// Filter menu
$('.filter-btn').click(function() {
    $('.filter-btn').removeClass('active');
    $(this).addClass('active');
    
    const filter = $(this).data('filter');
    
    if(filter === 'all') {
        $('.menu-item').fadeIn();
    } else {
        $('.menu-item').hide();
        $(`.menu-item[data-category="${filter}"]`).fadeIn();
    }
});

// Quantity controls
$('.qty-increase').click(function() {
    const id = $(this).data('id');
    const input = $(`#qty-${id}`);
    let qty = parseInt(input.val()) || 0;
    input.val(qty + 1);
});

$('.qty-decrease').click(function() {
    const id = $(this).data('id');
    const input = $(`#qty-${id}`);
    let qty = parseInt(input.val()) || 0;
    if(qty > 0) {
        input.val(qty - 1);
    }
});

// Add to cart
$('.add-to-cart').click(function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const price = $(this).data('price');
    const image = $(this).data('image');
    const qty = parseInt($(`#qty-${id}`).val()) || 0;
    
    if(qty === 0) {
        alert('Pilih jumlah minimal 1');
        return;
    }
    
    // Check if item already in cart
    const existingItem = cart.find(item => item.id === id);
    
    if(existingItem) {
        existingItem.qty += qty;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            qty: qty
        });
    }
    
    // Save to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Reset qty input
    $(`#qty-${id}`).val(0);
    
    // Update display
    updateCartDisplay();
    
    // Show success message
    alert(`${name} berhasil ditambahkan ke keranjang!`);
});

// Initialize on page load
$(document).ready(function() {
    updateCartDisplay();
});
</script>
@endpush