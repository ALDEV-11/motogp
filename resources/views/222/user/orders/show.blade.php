<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Detail Pesanan - MotoGP™</title>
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
                                        <li class="breadcrumb-item"><a href="{{ route('user.orders.index') }}">Pesanan Saya</a></li>
                                        <li class="breadcrumb-item active">Detail Pesanan #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <!-- Order Info Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Informasi Pesanan</h5>
                                            <span class="badge bg-{{ $order->status == 'pending' ? 'warning' : ($order->status == 'paid' ? 'success' : 'danger') }} text-{{ $order->status == 'success' ? 'white' : 'dark' }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-4">
                                            <div class="col-md-3">
                                                <small class="text-muted d-block mb-1">No. Pesanan</small>
                                                <h6 class="fw-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h6>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block mb-1">Tanggal</small>
                                                <h6 class="fw-bold">{{ $order->created_at->format('d M Y') }}</h6>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block mb-1">Pukul</small>
                                                <h6 class="fw-bold">{{ $order->created_at->format('H:i') }} WIB</h6>
                                            </div>
                                            <div class="col-md-3">
                                                <small class="text-muted d-block mb-1">Nama Pemesan</small>
                                                <h6 class="fw-bold">{{ $order->user->name ?? session('user_name') }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Detail Tiket Pesanan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Event</th>
                                                        <th>Jenis Tiket</th>
                                                        <th class="text-center">Qty</th>
                                                        <th class="text-end">Harga Satuan</th>
                                                        <th class="text-end">Subtotal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($order->orderDetails as $detail)
                                                        <tr>
                                                            <td>
                                                                <div class="fw-bold">{{ $detail->tiket->event->nama_event ?? 'Event Tidak Ditemukan' }}</div>
                                                                <small class="text-muted">
                                                                    {{ isset($detail->tiket->event->tanggal) ? \Carbon\Carbon::parse($detail->tiket->event->tanggal)->format('d M Y') : '-' }} - 
                                                                    {{ $detail->tiket->event->venue->nama_venue ?? 'N/A' }}
                                                                </small>
                                                            </td>
                                                            <td>{{ $detail->tiket->jenis_tiket ?? 'Tiket' }}</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-label-primary">{{ $detail->qty }}</span>
                                                            </td>
                                                            <td class="text-end">Rp {{ number_format($detail->tiket->harga ?? 0, 0, ',', '.') }}</td>
                                                            <td class="text-end">
                                                                <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    @if ($order->voucher)
                                                        <tr>
                                                            <td colspan="4" class="text-end text-success"><strong>Diskon Voucher ({{ $order->voucher->kode_voucher }})</strong></td>
                                                            <td class="text-end text-success">- Rp {{ number_format($order->voucher->potongan_harga, 0, ',', '.') }}</td>
                                                        </tr>
                                                    @endif
                                                    <tr>
                                                        <td colspan="4" class="text-end"><strong>Total Harga Pesanan</strong></td>
                                                        <td class="text-end"><strong class="text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status Timeline -->
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h5 class="mb-0">Status Pesanan</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline">
                                            <!-- Created -->
                                            <div class="timeline-item pb-4">
                                                <span class="timeline-indicator rounded-circle bg-success"></span>
                                                <div class="timeline-content ms-3">
                                                    <small class="text-muted">{{ $order->created_at->format('d M Y H:i') }}</small>
                                                    <h6 class="fw-bold">Pesanan Dibuat</h6>
                                                    <p class="text-muted mb-0">Pesanan Anda telah berhasil dibuat dan menunggu pembayaran.</p>
                                                </div>
                                            </div>

                                            <!-- Pending Payment -->
                                            <div class="timeline-item pb-4">
                                                <span class="timeline-indicator rounded-circle {{ $order->status == 'pending' ? 'bg-warning' : 'bg-success' }}"></span>
                                                <div class="timeline-content ms-3">
                                                    @if ($order->status == 'pending')
                                                        <small class="text-muted">Menunggu...</small>
                                                    @else
                                                        <small class="text-muted">{{ $order->updated_at->format('d M Y H:i') }}</small>
                                                    @endif
                                                    <h6 class="fw-bold">Pembayaran Dikonfirmasi</h6>
                                                    <p class="text-muted mb-0">Pembayaran Anda akan diverifikasi dalam waktu 24 jam.</p>
                                                </div>
                                            </div>

                                            <!-- Completed -->
                                            <div class="timeline-item">
                                                <span class="timeline-indicator rounded-circle {{ $order->status == 'paid' ? 'bg-success' : 'bg-light border' }}"></span>
                                                <div class="timeline-content ms-3">
                                                    <small class="text-muted">Selesai</small>
                                                    <h6 class="fw-bold">Tiket Siap Diunduh</h6>
                                                    <p class="text-muted mb-0">Tiket digital Anda akan tersedia di akun Anda.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-md-4">
                                <!-- Payment Status Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Status Pembayaran</h6>
                                    </div>
                                    <div class="card-body text-center">
                                        @if ($order->status == 'pending')
                                            <div class="mb-3">
                                                <i class="bx bx-time-five" style="font-size: 2.5rem; color: #ff9800;"></i>
                                            </div>
                                            <h6 class="fw-bold">Menunggu Pembayaran</h6>
                                            <p class="text-muted mb-3">Silakan selesaikan pembayaran dalam 24 jam</p>
                                            <form method="POST" action="{{ route('user.orders.pay', $order->id) }}" onsubmit="return confirm('Konfirmasi pembayaran untuk order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}?');">
                                                @csrf
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bx bx-credit-card me-1"></i> Konfirmasi Pembayaran
                                                </button>
                                            </form>
                                        @elseif ($order->status == 'paid')
                                            <div class="mb-3">
                                                <i class="bx bx-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                                            </div>
                                            <h6 class="fw-bold">Pembayaran Berhasil</h6>
                                            <p class="text-muted mb-0">Tiket Anda akan segera diproses</p>
                                        @else
                                            <div class="mb-3">
                                                <i class="bx bx-x-circle" style="font-size: 2.5rem; color: #dc3545;"></i>
                                            </div>
                                            <h6 class="fw-bold">Pesanan Dibatalkan</h6>
                                            <p class="text-muted mb-0">Hubungi customer service untuk bantuan</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Order Summary -->
                                

                                <!-- Action Buttons -->
                                <div class="mt-4">
                                    <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary w-100 mb-2">
                                        <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar Pesanan
                                    </a>
                                    <a href="{{ route('user.events.index') }}" class="btn btn-outline-primary w-100">
                                        <i class="bx bx-plus me-1"></i> Pesan Tiket Lagi
                                    </a>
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

    @include('components.sweet-alert')
</body>
</html>
