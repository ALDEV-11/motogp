<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>User Dashboard - MotoGP™</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <script src="{{ asset('dist-dashboard/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>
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
                                        <span class="avatar-initial rounded-circle bg-label-info">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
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
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h4 class="fw-bold mb-4">Halo, {{ session('user_name') }}! 👋</h4>
                                <p class="text-muted">Selamat datang di dashboard pengguna MotoGP™. Pesan tiket event favorit Anda sekarang.</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Pesanan Saya</h6>
                                                <p class="card-text display-6 fw-bold">{{ \App\Models\Order::where('user_id', session('user_id'))->count() }}</p>
                                            </div>
                                            <i class="bx bx-list-check bx-lg text-primary"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title">Tiket Saya</h6>
                                                <p class="card-text display-6 fw-bold">{{ \App\Models\Attendee::whereHas('orderDetail.order', function($q) { $q->where('user_id', session('user_id')); })->count() }}</p>
                                            </div>
                                            <i class="bx bx-receipt bx-lg text-success"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-4">
                                <a href="{{ route('user.vouchers.index') }}" style="text-decoration: none; color: inherit;">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="card-title">Voucher Promo</h6>
                                                    <p class="card-text display-6 fw-bold">{{ \App\Models\Voucher::where('is_aktif', true)->where('stok', '>', 0)->count() }}</p>
                                                </div>
                                                <i class="bx bx-gift bx-lg text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Event Mendatang Section -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="fw-bold mb-3">Event Mendatang</h5>
                                <div class="row">
                                    @php
                                        $nextMonth = now()->addMonth()->toDateString();
                                        $upcomingEvents = \App\Models\Event::where('tanggal', '>=', now()->toDateString())
                                            ->where('tanggal', '<=', $nextMonth)
                                            ->whereHas('venue')
                                            ->orderBy('tanggal', 'asc')
                                            ->get();
                                    @endphp
                                    @forelse($upcomingEvents as $event)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <a href="{{ route('user.events.show', $event->id) }}" class="text-decoration-none">
                                                <div class="card h-100 shadow-sm transition-all">
                                                    @if ($event->gambar)
                                                        <img src="{{ asset('storage/' . $event->gambar) }}" class="card-img-top" alt="{{ $event->nama_event }}" style="height: 160px; object-fit: cover;">
                                                    @else
                                                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                                            <i class="bx bx-image-add text-muted" style="font-size: 2.5rem;"></i>
                                                        </div>
                                                    @endif
                                                    <div class="card-body p-3">
                                                        <h5 class="card-title fw-bold mb-1 text-dark">{{ $event->nama_event }}</h5>
                                                        <p class="card-text small text-muted mb-2">
                                                      <i class="bx bx-map text-primary me-1"></i>{{ $event->venue->nama_venue ?? 'Venue tidak tersedia' }}
                                                        </p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="small text-dark font-weight-bold">
                                                                <i class="bx bx-calendar text-success me-1"></i>{{ \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') }}
                                                            </span>
                                                            <span class="badge bg-label-primary">Pesan</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-light border text-center py-4" role="alert">
                                                <i class="bx bx-calendar-x text-muted mb-2" style="font-size: 2rem;"></i>
                                                <p class="text-muted mb-0">Tidak ada event dalam 1 bulan ke depan</p>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- Voucher Promo Section -->
                        <div class="row mt-4" id="voucher-promo">
                            <div class="col-md-12">
                                <h5 class="fw-bold mb-3">
                                    <i class="bx bx-gift me-2"></i> Promo Voucher Tersedia
                                </h5>
                                <div class="row">
                                    @php
                                        $now = now();
                                        $dashboardVouchers = \App\Models\Voucher::where('is_aktif', true)
                                            ->where('stok', '>', 0)
                                            ->where(function ($query) use ($now) {
                                                $query->whereNull('tanggal_mulai')
                                                      ->orWhere('tanggal_mulai', '<=', $now);
                                            })
                                            ->where(function ($query) use ($now) {
                                                $query->whereNull('tanggal_berakhir')
                                                      ->orWhere('tanggal_berakhir', '>=', $now);
                                            })
                                            ->get();
                                    @endphp
                                    @forelse($dashboardVouchers as $voucher)
                                        <div class="col-md-6 col-lg-4 mb-3">
                                            <div class="card border-2 h-100" style="border-color: var(--bs-primary); border-style: dashed;">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                                        <div>
                                                            <span class="badge bg-primary text-white">
                                                                <i class="bx bx-gift"></i> PROMO
                                                            </span>
                                                        </div>
                                                        <div class="text-end">
                                                            <small class="text-muted d-block">Stok Tersisa</small>
                                                            <h6 class="mb-0 fw-bold text-danger">{{ $voucher->stok }}</h6>
                                                        </div>
                                                    </div>

                                                    <h5 class="card-title fw-bold mb-1 text-primary">{{ $voucher->kode_voucher }}</h5>
                                                    
                                                    <div class="mb-3">
                                                        <div class="display-6 fw-bold text-success" style="font-size: 1.5rem;">
                                                            Rp {{ number_format($voucher->potongan_harga, 0, ',', '.') }}
                                                        </div>
                                                        <small class="text-muted">Potongan harga tiket</small>
                                                    </div>

                                                    @if($voucher->tanggal_berakhir)
                                                        <div class="mb-3 d-flex align-items-center">
                                                            <i class="bx bx-time-five text-danger me-1"></i>
                                                            <small class="text-danger fw-bold">Berakhir: {{ $voucher->tanggal_berakhir->format('d M Y') }}</small>
                                                        </div>
                                                    @else
                                                        <div class="mb-3 d-flex align-items-center">
                                                            <i class="bx bx-infinite text-muted me-1"></i>
                                                            <small class="text-muted">Berlaku selamanya</small>
                                                        </div>
                                                    @endif

                                                    <button type="button" class="btn btn-primary w-100" onclick="copyVoucherCode('{{ $voucher->kode_voucher }}', this)">
                                                        <i class="bx bx-copy me-1"></i> <span id="btn-text-{{ $voucher->id }}">Salin Kode</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-info py-4 text-center" role="alert">
                                                <i class="bx bx-info-circle mb-2" style="font-size: 2rem;"></i>
                                                <p class="mb-0">Tidak ada voucher promo yang tersedia saat ini. Periksa kembali nanti!</p>
                                            </div>
                                        </div>
                                    @endforelse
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
        // Fungsi salin kode voucher
        function copyVoucherCode(code, button) {
            // Copy ke clipboard
            navigator.clipboard.writeText(code).then(function() {
                // Ubah teks tombol
                const voucherId = button.id.replace('btn-', '').replace('copy-', '');
                const btnText = button.querySelector('span') || button;
                const originalText = btnText.textContent;
                
                // Tampilkan notifikasi salin berhasil
                btnText.innerHTML = '<i class="bx bx-check me-1"></i> Tersalin!';
                button.classList.remove('btn-primary');
                button.classList.add('btn-success');
                
                // Kembalikan ke semula setelah 2 detik
                setTimeout(function() {
                    btnText.innerHTML = '<i class="bx bx-copy me-1"></i> Salin Kode';
                    button.classList.remove('btn-success');
                    button.classList.add('btn-primary');
                }, 2000);
            }).catch(function(err) {
                console.error('Gagal menyalin kode:', err);
                alert('Gagal menyalin kode, silakan coba lagi');
            });
        }
    </script>

    @include('components.sweet-alert')
</body>
</html>