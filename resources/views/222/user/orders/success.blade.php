<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Pesanan Berhasil - MotoGP™</title>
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
                        <div class="row">
                            <div class="col-md-8">
                                <!-- Order Details -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Detail Pesanan</h5>
                                            <span class="badge bg-warning text-dark">{{ ucfirst($order->status) }}</span>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Order Header Info -->
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">Nomor Pesanan</small>
                                                <h6 class="fw-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h6>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">Tanggal Pesanan</small>
                                                <h6 class="fw-bold">{{ $order->created_at->format('d M Y H:i') }}</h6>
                                            </div>
                                        </div>

                                        <hr>

                                        <!-- Order Items -->
                                        <h6 class="fw-bold mb-3">Detail Item Pesanan</h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover">
                                                <thead class="table-light">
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
                                                                <small class="text-muted">{{ isset($detail->tiket->event->tanggal) ? \Carbon\Carbon::parse($detail->tiket->event->tanggal)->format('d M Y') : '-' }}</small>
                                                            </td>
                                                            <td>{{ $detail->tiket->jenis_tiket ?? 'Tiket' }}</td>
                                                            <td class="text-center">
                                                                <span class="badge bg-label-info">{{ $detail->qty }}</span>
                                                            </td>
                                                            <td class="text-end">Rp {{ number_format($detail->tiket->harga ?? 0, 0, ',', '.') }}</td>
                                                            <td class="text-end">
                                                                <span class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Instructions -->
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="bx bx-info-circle me-2"></i> Instruksi Pembayaran
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-info mb-3" role="alert">
                                            <strong>Status Pesanan:</strong> Menunggu Pembayaran
                                        </div>

                                        <h6 class="fw-bold mb-3">Langkah-langkah Pembayaran:</h6>
                                        <ol>
                                            <li class="mb-2">
                                                <strong>Salin Nomor Pesanan</strong>
                                                <br>
                                                <code class="bg-light p-2 d-inline-block mt-1">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</code>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Pilih Metode Pembayaran</strong>
                                                <br>
                                                <span class="badge bg-secondary">Bank Transfer</span>
                                                <span class="badge bg-secondary">E-Wallet</span>
                                                <span class="badge bg-secondary">Kartu Kredit</span>
                                            </li>
                                            <li class="mb-2">
                                                <strong>Lakukan Pembayaran</strong>
                                                <br>
                                                Transfer total harga sesuai dengan metode pilihan Anda.
                                            </li>
                                            <li>
                                                <strong>Konfirmasi Pembayaran</strong>
                                                <br>
                                                Pesanan Anda akan otomatis diverifikasi setelah pembayaran diterima.
                                            </li>
                                        </ol>

                                        <div class="alert alert-warning mt-4" role="alert">
                                            <strong>Perhatian:</strong> Pesanan akan dibatalkan jika pembayaran tidak diterima dalam 24 jam.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Summary Section -->
                            <div class="col-md-4">
                                <!-- Order Summary Card -->
                                <div class="card sticky-top" style="top: 20px;">
                                    <div class="card-header bg-primary text-white">
                                        <h6 class="mb-0">Ringkasan Pesanan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <small class="text-muted d-block mb-2">Jumlah Item</small>
                                            <h5 class="fw-bold">{{ $order->orderDetails->sum('qty') }} Tiket</h5>
                                        </div>

                                        <hr>

                                        <div class="mb-3">
                                            <small class="text-muted d-block mb-2">Detail Harga</small>
                                            @foreach ($order->orderDetails as $detail)
                                                <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                                                    <span>{{ $detail->tiket->jenis_tiket ?? 'Tiket' }} ({{ $detail->qty }}x)</span>
                                                    <span class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <hr>

                                        <div class="mb-4">
                                            @if ($order->voucher)
                                                <div class="alert alert-success mb-3" role="alert">
                                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                                        <strong class="d-flex align-items-center">
                                                            <i class="bx bx-gift me-2"></i> Voucher Diterapkan
                                                        </strong>
                                                        <span class="badge bg-success">{{ $order->voucher->kode_voucher }}</span>
                                                    </div>
                                                    <small class="d-block">Diskon: <strong>Rp {{ number_format($order->voucher->potongan_harga, 0, ',', '.') }}</strong></small>
                                                </div>
                                            @endif
                                        </div>

                                        <hr>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold">Total Harga:</span>
                                                <h4 class="mb-0 text-primary fw-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</h4>
                                            </div>
                                        </div>

                                        @if ($order->status === 'pending')
                                            <form method="POST" action="{{ route('user.orders.pay', $order->id) }}" onsubmit="return confirm('Konfirmasi pembayaran?');" class="mb-2">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100 mb-2">
                                                    <i class="bx bx-check-circle me-1"></i> Konfirmasi Pembayaran
                                                </button>
                                            </form>
                                        @else
                                            <div class="alert alert-success mb-2" role="alert">
                                                <i class="bx bx-check-circle me-1"></i> Pembayaran sudah dikonfirmasi
                                            </div>
                                        @endif

                                        <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-primary w-100 mb-2">
                                            <i class="bx bx-file me-1"></i> Lihat Detail
                                        </a>

                                        <a href="{{ route('user.events.index') }}" class="btn btn-outline-secondary w-100">
                                            <i class="bx bx-arrow-back me-1"></i> Lanjut Belanja
                                        </a>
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
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Pesanan Berhasil Dibuat!',
                text: 'Silakan lanjutkan pembayaran untuk mengkonfirmasi pesanan Anda.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#3085d6',
                allowOutsideClick: false,
                allowEscapeKey: false
            });
        });
    </script>

    @include('components.sweet-alert')
</body>
</html>
