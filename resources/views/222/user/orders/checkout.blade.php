<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>Checkout - {{ $event->nama_event }} - MotoGP™</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="{{ asset('dist-dashboard/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('222.user.events.partials.sidebar')

            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached bg-navbar-light" data-bs-theme="light">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle bg-label-danger">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><h6 class="dropdown-header">{{ session('user_name') }}</h6></li>
                                    <li><hr class="dropdown-divider" /></li>
                                    <li>
                                        <form method="POST" action="{{ route('auth.logout') }}" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="dropdown-item" style="background: none; border: none; padding: 0.5rem 1rem; width: 100%; text-align: left; cursor: pointer;">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Logout</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Breadcrumb -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">Dashboard</a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('user.events.index') }}">Event</a></li>
                                        <li class="breadcrumb-item"><a href="{{ route('user.events.show', $event->id) }}">{{ $event->nama_event }}</a></li>
                                        <li class="breadcrumb-item active">Checkout</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                        <!-- Error Alert -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h6 class="alert-heading d-flex align-items-center">
                                    <i class="bx bx-error-circle me-2"></i> Terjadi Kesalahan
                                </h6>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bx bx-error-circle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="row">
                            <!-- Form Section -->
                            <div class="col-md-8">
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">
                                            <i class="bx bx-receipt me-2"></i> Pilih Tiket
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($event->tikets->count() > 0)
                                            <form id="checkoutForm" method="POST" action="{{ route('user.orders.store', $event->id) }}">
                                                @csrf

                                                <div class="row">
                                                    @foreach ($event->tikets as $index => $tiket)
                                                        <div class="col-md-6 mb-4">
                                                            <div class="card border">
                                                                <div class="card-body">
                                                                    <h6 class="card-title fw-bold mb-3">{{ $tiket->jenis_tiket }}</h6>

                                                                    <div class="row text-sm mb-3">
                                                                        <div class="col-6">
                                                                            <small class="text-muted d-block">Harga</small>
                                                                            <h6 class="fw-bold text-primary">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</h6>
                                                                        </div>
                                                                        <div class="col-6">
                                                                            <small class="text-muted d-block">Kuota</small>
                                                                            <h6 class="fw-bold text-info">{{ $tiket->kuota }}</h6>
                                                                        </div>
                                                                    </div>

                                                                    <hr>

                                                                    <!-- Quantity Input -->
                                                                    <div class="mt-3">
                                                                        <label class="form-label small mb-2">Jumlah Tiket</label>
                                                                        <div class="input-group input-group-sm">
                                                                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty({{ $tiket->id }})">
                                                                                <i class="bx bx-minus"></i>
                                                                            </button>
                                                                            <input type="number" 
                                                                                   class="form-control text-center quantity-input" 
                                                                                   name="items[{{ $index }}][qty]" 
                                                                                   id="qty_{{ $tiket->id }}" 
                                                                                   value="0" 
                                                                                   min="0" 
                                                                                   max="{{ $tiket->kuota }}"
                                                                                   data-tiket-id="{{ $tiket->id }}"
                                                                                   data-harga="{{ $tiket->harga }}"
                                                                                   data-jenis="{{ $tiket->jenis_tiket }}"
                                                                                   onchange="updateSummary()">
                                                                            <input type="hidden" name="items[{{ $index }}][tiket_id]" value="{{ $tiket->id }}">
                                                                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQty({{ $tiket->id }}, {{ $tiket->kuota }})">
                                                                                <i class="bx bx-plus"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>

                                                                    <div class="mt-2 text-end">
                                                                        <small class="text-muted">
                                                                            Subtotal: <span class="fw-bold subtotal-{{ $tiket->id }}">Rp 0</span>
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="mt-5 pt-3 border-top">
                                                    <a href="{{ route('user.events.show', $event->id) }}" class="btn btn-outline-secondary me-2">
                                                        <i class="bx bx-arrow-back me-1"></i> Kembali
                                                    </a>
                                                    <button type="button" class="btn btn-outline-warning me-2" onclick="resetOrder()">
                                                        <i class="bx bx-refresh me-1"></i> Reset Pesanan
                                                    </button>
                                                    <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                                        <i class="bx bx-check me-1"></i> Lanjutkan ke Pembayaran
                                                    </button>
                                                </div>
                                            </form>
                                        @else
                                            <div class="alert alert-info" role="alert">
                                                <i class="bx bx-info-circle me-2"></i>
                                                Belum ada tiket yang tersedia untuk event ini.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Section -->
                            <div class="col-md-4">
                                <!-- Event Info -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Informasi Event</h6>
                                    </div>
                                    <div class="card-body">
                                        @if ($event->gambar)
                                            <img src="{{ asset('storage/' . $event->gambar) }}" class="img-fluid rounded mb-3" alt="{{ $event->nama_event }}" style="height: 150px; object-fit: cover; width: 100%;">
                                        @endif

                                        <h6 class="fw-bold">{{ $event->nama_event }}</h6>
                                        <small class="text-muted d-block mb-2">
                                            <i class="bx bx-calendar me-1"></i>
                                            {{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}
                                        </small>
                                        <small class="text-muted d-block">
                                            <i class="bx bx-map me-1"></i>
                                            {{ $event->venue->nama_venue ?? 'N/A' }}
                                        </small>
                                    </div>
                                </div>

                                <!-- Voucher Section -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="bx bx-gift me-2"></i> Kode Voucher
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="voucherMessage"></div>
                                        <form id="voucherForm" onsubmit="return validateVoucher(event);" class="mb-3">
                                            <div class="input-group input-group-sm">
                                                <input 
                                                    type="text" 
                                                    class="form-control" 
                                                    id="voucherCode" 
                                                    placeholder="Masukkan kode voucher" 
                                                    autocomplete="off"
                                                    maxlength="50">
                                                <button class="btn btn-outline-primary" type="submit" id="validateBtn">
                                                    <i class="bx bx-check"></i> Validasi
                                                </button>
                                            </div>
                                        </form>
                                        <div id="voucherDetails" style="display: none;">
                                            <div class="alert alert-success mb-3" role="alert">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <strong id="voucherSuccess">Voucher Berhasil!</strong><br>
                                                        <small id="voucherInfo"></small>
                                                    </div>
                                                    <button type="button" class="btn-close btn-sm" onclick="removeVoucher()" title="Hapus voucher"></button>
                                                </div>
                                            </div>
                                            <input type="hidden" id="voucherIdInput" name="voucher_id" form="checkoutForm">
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                <div class="card sticky-top" style="top: 20px;">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Ringkasan Pesanan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="summary-container">
                                            <p class="text-muted text-center py-4">Pilih tiket untuk melihat ringkasan</p>
                                        </div>

                                        <hr>

                                        <div id="discountSection" style="display: none;" class="mb-3">
                                            <div class="d-flex justify-content-between align-items-center text-success mb-2">
                                                <span class="small">Diskon Voucher:</span>
                                                <small class="fw-bold" id="discountAmount">- Rp 0</small>
                                            </div>
                                            <hr style="margin: 0.5rem 0;">
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-bold">Total Harga:</span>
                                            <h5 class="mb-0 text-primary fw-bold" id="totalPrice">Rp 0</h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('dist-dashboard/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/main.js') }}"></script>

    <script>
        // Data tiket dari server
        const tiketData = {
            @foreach ($event->tikets as $tiket)
                {{ $tiket->id }}: { harga: {{ $tiket->harga }}, kuota: {{ $tiket->kuota }}, jenis: '{{ $tiket->jenis_tiket }}' },
            @endforeach
        };

        // State untuk tracking voucher
        let selectedVoucher = null;
        let voucherDiscount = 0;

        // Fungsi validasi voucher via AJAX
        async function validateVoucher(e) {
            e.preventDefault();
            
            const voucherCode = document.getElementById('voucherCode').value.trim();
            const validateBtn = document.getElementById('validateBtn');
            const messageDiv = document.getElementById('voucherMessage');
            
            if (!voucherCode) {
                messageDiv.innerHTML = '<div class="alert alert-warning alert-sm mb-2" role="alert"><small>Silakan masukkan kode voucher</small></div>';
                return false;
            }

            // Disable button dan show loading
            validateBtn.disabled = true;
            validateBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

            try {
                const response = await fetch('{{ route("user.voucher.validate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        kode_voucher: voucherCode
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Voucher valid
                    selectedVoucher = data.voucher;
                    voucherDiscount = data.voucher.potongan_harga;
                    
                    // Update display
                    document.getElementById('voucherCode').value = '';
                    document.getElementById('voucherDetails').style.display = 'block';
                    document.getElementById('voucherInfo').innerHTML = `Diskon Rp ${data.voucher.potongan_harga.toLocaleString('id-ID')} (${data.voucher.kode_voucher})`;
                    document.getElementById('voucherIdInput').value = data.voucher.id;
                    messageDiv.innerHTML = '';
                    
                    // Update summary dengan diskon
                    updateSummary();
                } else {
                    // Voucher invalid
                    selectedVoucher = null;
                    voucherDiscount = 0;
                    document.getElementById('voucherDetails').style.display = 'none';
                    messageDiv.innerHTML = `<div class="alert alert-danger alert-sm mb-2" role="alert"><small>${data.message}</small></div>`;
                    updateSummary();
                }
            } catch (error) {
                console.error('Error:', error);
                selectedVoucher = null;
                voucherDiscount = 0;
                document.getElementById('voucherDetails').style.display = 'none';
                messageDiv.innerHTML = '<div class="alert alert-danger alert-sm mb-2" role="alert"><small>Terjadi kesalahan saat validasi voucher</small></div>';
                updateSummary();
            } finally {
                // Re-enable button
                validateBtn.disabled = false;
                validateBtn.innerHTML = '<i class="bx bx-check"></i> Validasi';
            }

            return false;
        }

        // Fungsi hapus voucher
        function removeVoucher() {
            selectedVoucher = null;
            voucherDiscount = 0;
            document.getElementById('voucherDetails').style.display = 'none';
            document.getElementById('voucherIdInput').value = '';
            document.getElementById('voucherCode').value = '';
            document.getElementById('voucherMessage').innerHTML = '';
            updateSummary();
        }

        // Fungsi menambah quantity
        function increaseQty(tiketId, maxQty) {
            const input = document.getElementById('qty_' + tiketId);
            let currentQty = parseInt(input.value) || 0;
            
            if (currentQty < maxQty) {
                input.value = currentQty + 1;
                updateSummary();
            }
        }

        // Fungsi mengurangi quantity
        function decreaseQty(tiketId) {
            const input = document.getElementById('qty_' + tiketId);
            let currentQty = parseInt(input.value) || 0;
            
            if (currentQty > 0) {
                input.value = currentQty - 1;
                updateSummary();
            }
        }

        // Fungsi update ringkasan pesanan
        function updateSummary() {
            let subtotalPrice = 0;
            let summaryHtml = '';
            let hasSelection = false;

            // Loop semua input quantity
            document.querySelectorAll('.quantity-input').forEach(input => {
                const qty = parseInt(input.value) || 0;
                
                if (qty > 0) {
                    hasSelection = true;
                    const tiketId = input.dataset.tiketId;
                    const harga = parseInt(input.dataset.harga);
                    const jenis = input.dataset.jenis;
                    const subtotal = qty * harga;
                    
                    subtotalPrice += subtotal;

                    // Update subtotal di card
                    const subtotalEl = document.querySelector('.subtotal-' + tiketId);
                    if (subtotalEl) {
                        subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
                    }

                    // Tambah ke summary
                    summaryHtml += `
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <div>
                                <strong style="font-size: 0.9rem;">${jenis}</strong><br>
                                <span class="text-muted" style="font-size: 0.85rem;">${qty}x Rp ${harga.toLocaleString('id-ID')}</span>
                            </div>
                            <small class="fw-bold">Rp ${subtotal.toLocaleString('id-ID')}</small>
                        </div>
                    `;
                }
            });

            // Update summary container
            const summaryContainer = document.getElementById('summary-container');
            if (summaryContainer) {
                if (hasSelection) {
                    summaryContainer.innerHTML = summaryHtml;
                } else {
                    summaryContainer.innerHTML = '<p class="text-muted text-center py-4">Pilih tiket untuk melihat ringkasan</p>';
                }
            }

            // Calculate final total dengan diskon
            let totalPrice = subtotalPrice;
            let finalDiscount = 0;
            
            if (voucherDiscount > 0) {
                finalDiscount = Math.min(voucherDiscount, subtotalPrice);
                totalPrice = subtotalPrice - finalDiscount;
            }

            // Show/hide discount section
            const discountSection = document.getElementById('discountSection');
            if (finalDiscount > 0) {
                document.getElementById('discountAmount').textContent = '- Rp ' + finalDiscount.toLocaleString('id-ID');
                discountSection.style.display = 'block';
            } else {
                discountSection.style.display = 'none';
            }

            // Update total price
            const totalPriceEl = document.getElementById('totalPrice');
            if (totalPriceEl) {
                totalPriceEl.textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
            }

            // Enable/disable submit button
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.disabled = !hasSelection;
            }
        }

        // Fungsi reset pesanan
        function resetOrder() {
            if (!confirm('Apakah Anda yakin ingin mereset semua pesanan?')) {
                return;
            }

            // Reset semua quantity ke 0
            document.querySelectorAll('.quantity-input').forEach(input => {
                input.value = 0;
            });

            // Update summary
            updateSummary();
            alert('Pesanan telah direset.');
        }

        // Validasi form sebelum submit
        const checkoutForm = document.getElementById('checkoutForm');
        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                let hasItems = false;
                let itemCount = 0;
                
                // Cek apakah ada item dengan qty > 0
                document.querySelectorAll('.quantity-input').forEach(input => {
                    const qty = parseInt(input.value) || 0;
                    if (qty > 0) {
                        hasItems = true;
                        itemCount += qty;
                    }
                });

                if (!hasItems || itemCount === 0) {
                    e.preventDefault();
                    alert('Pilih minimal 1 tiket dengan jumlah > 0');
                    return false;
                }

                // Hapus semua items dengan qty 0 sebelum submit
                document.querySelectorAll('.quantity-input').forEach(input => {
                    const qty = parseInt(input.value) || 0;
                    if (qty === 0) {
                        // Temukan parent row dan hapus semua input di dalamnya
                        const itemContainer = input.closest('div');
                        const rowContainer = itemContainer.closest('div');
                        
                        // Hapus input qty dan tiket_id
                        input.remove();
                        rowContainer.querySelector('input[type="hidden"]').remove();
                    }
                });
            });
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateSummary();
        });
    </script>

    @include('components.sweet-alert')
</body>
</html>
