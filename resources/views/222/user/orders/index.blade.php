<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Pesanan Saya - MotoGP™</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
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
                        <!-- Header -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h2 class="fw-bold mb-2">Pesanan Saya</h2>
                                        <p class="text-muted">Kelola dan lihat semua pesanan tiket Anda</p>
                                    </div>
                                    <a href="{{ route('user.events.index') }}" class="btn btn-primary">
                                        <i class="bx bx-plus me-1"></i>
                                        Pesan Tiket Baru
                                    </a>
                                </div>
                            </div>
                        </div>

                        @if ($orders->count() > 0)
                            <!-- Orders List -->
                            <div class="row">
                                @foreach ($orders as $order)
                                    <div class="col-md-12 mb-4">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-md-8">
                                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                                            <div>
                                                                <h6 class="fw-bold mb-1">Pesanan #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h6>
                                                                <small class="text-muted">
                                                                    <i class="bx bx-calendar me-1"></i>
                                                                    {{ $order->created_at->format('d M Y H:i') }}
                                                                </small>
                                                            </div>
                                                            <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'paid' ? 'success' : 'danger') }} text-{{ $order->status == 'success' ? 'white' : 'dark' }}">
                                                                {{ ucfirst($order->status) }}
                                                            </span>
                                                        </div>

                                                        <!-- Order Items Preview -->
                                                        <div class="mb-3">
                                                            @foreach ($order->orderDetails as $detail)
                                                                <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                                                                    <span>
                                                                        <strong>{{ $detail->tiket->event->nama_event ?? 'Event Tidak Ditemukan' }}</strong><br>
                                                                        <small class="text-muted">{{ $detail->tiket->jenis_tiket ?? 'Tiket' }} ({{ $detail->qty }}x)</small>
                                                                    </span>
                                                                    <span class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 text-md-end">
                                                        <div class="mb-3">
                                                            <small class="text-muted d-block mb-1">Total Pesanan</small>
                                                            <h5 class="fw-bold text-primary mb-3">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</h5>
                                                        </div>

                                                        <div class="d-flex justify-content-md-end gap-2">
                                                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-primary">
                                                                <i class="bx bx-detail me-1"></i> Lihat Detail
                                                            </a>
    
                                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('deleteOrder{{ $order->id }}', 'Apakah Anda yakin ingin menghapus pesanan ini?')">
                                                                <i class="bx bx-trash me-1"></i> Hapus
                                                            </button>
                                                            <form id="deleteOrder{{ $order->id }}" action="{{ route('user.orders.destroy', $order->id) }}" method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Pagination -->
                            <div class="row">
                                <div class="col-12 d-flex justify-content-center">
                                    {{ $orders->links() }}
                                </div>
                            </div>
                        @else
                            <!-- Empty State -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body text-center py-5">
                                            <i class="bx bx-list-check text-muted" style="font-size: 3rem;"></i>
                                            <h5 class="mt-3 text-muted">Belum Ada Pesanan</h5>
                                            <p class="text-muted mb-3">Anda belum melakukan pemesanan tiket apapun</p>
                                            <a href="{{ route('user.events.index') }}" class="btn btn-primary">
                                                <i class="bx bx-plus me-1"></i>
                                                Mulai Pesan Tiket
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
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

    @include('components.sweet-alert')
</body>
</html>
