<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Detail Order - MotoGP™ Admin</title>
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
            @include('222.admin.partials.sidebar')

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
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0">
                                        <i class="bx bx-chevron-left me-2"></i> Detail Order #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                                    </h4>
                                    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">
                                        <i class="bx bx-arrow-back me-1"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8">
                                <!-- Order Information -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Informasi Order</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">Nomor Order</small>
                                                <h6 class="fw-bold">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h6>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">Tanggal Order</small>
                                                <h6 class="fw-bold">{{ $order->created_at->format('d M Y H:i') }}</h6>
                                            </div>
                                        </div>

                                        <hr>

                                        <!-- User Information -->
                                        <h6 class="fw-bold mb-3">Data Pembeli</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted d-block mb-1">Nama</small>
                                                <p class="mb-0">{{ $order->user->name }}</p>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted d-block mb-1">Email</small>
                                                <p class="mb-0">{{ $order->user->email }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Detail Item Pesanan</h6>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover mb-0">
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
                                                            <div class="fw-bold">{{ $detail->tiket->event->nama_event }}</div>
                                                            <small class="text-muted">{{ \Carbon\Carbon::parse($detail->tiket->event->tanggal)->format('d M Y') }}</small>
                                                        </td>
                                                        <td>{{ $detail->tiket->jenis_tiket }}</td>
                                                        <td class="text-center">
                                                            <span class="badge bg-label-info">{{ $detail->qty }}</span>
                                                        </td>
                                                        <td class="text-end">Rp {{ number_format($detail->tiket->harga, 0, ',', '.') }}</td>
                                                        <td class="text-end">
                                                            <span class="fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Order Status -->
                                <div class="card">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Ubah Status Order</h6>
                                    </div>
                                    <div class="card-body">
                                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}" class="row g-3">
                                            @csrf
                                            <div class="col-md-8">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select" required>
                                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>Paid</option>
                                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">&nbsp;</label>
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="bx bx-check me-1"></i> Update Status
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Sidebar -->
                            <div class="col-md-4">
                                <!-- Status Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Status Pesanan</h6>
                                    </div>
                                    <div class="card-body text-center">
                                         @php
                                             $totalTickets = $order->attendees->count();
                                             $checkedInTickets = $order->attendees->where('status_checkin', 'sudah')->count();
                                         @endphp

                                         @if($totalTickets > 0)
                                             <div class="mb-3">
                                                 @if($checkedInTickets == $totalTickets)
                                                     <i class="bx bx-check-double" style="font-size: 2.5rem; color: #28a745;"></i>
                                                     <h6 class="fw-bold mt-2">Check-in Selesai</h6>
                                                     <p class="text-success small mb-0">Semua {{ $totalTickets }} tiket sudah check-in</p>
                                                 @else
                                                     <i class="bx bx-user" style="font-size: 2.5rem; color: #8592a3;"></i>
                                                     <h6 class="fw-bold mt-2">Belum Check-in</h6>
                                                     <p class="text-muted small mb-0">{{ $totalTickets }} tiket menunggu check-in</p>
                                                 @endif
                                             </div>
                                         @elseif ($order->status === 'pending')
                                             <div class="mb-3">
                                                 <i class="bx bx-time-five" style="font-size: 2.5rem; color: #ff9800;"></i>
                                             </div>
                                             <h6 class="fw-bold">Menunggu Pembayaran</h6>
                                             <p class="text-muted small">Tunggu user untuk melakukan pembayaran</p>
                                         @elseif ($order->status === 'paid')
                                             <div class="mb-3">
                                                 <i class="bx bx-check-circle" style="font-size: 2.5rem; color: #28a745;"></i>
                                             </div>
                                             <h6 class="fw-bold">Pembayaran Dikonfirmasi</h6>
                                             <p class="text-muted small">Proses pemenuhan pesanan</p>
                                         @elseif ($order->status === 'completed')
                                             <div class="mb-3">
                                                 <i class="bx bx-check-double" style="font-size: 2.5rem; color: #17a2b8;"></i>
                                             </div>
                                             <h6 class="fw-bold">Pesanan Selesai</h6>
                                             <p class="text-muted small">Tiket sudah diterima user</p>
                                         @else
                                             <div class="mb-3">
                                                 <i class="bx bx-x-circle" style="font-size: 2.5rem; color: #dc3545;"></i>
                                             </div>
                                             <h6 class="fw-bold">Pesanan Dibatalkan</h6>
                                             <p class="text-muted small">Order telah dibatalkan</p>
                                         @endif
                                    </div>
                                </div>

                                <!-- Summary Card -->
                                <div class="card mb-4">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">Ringkasan Pembayaran</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <small class="text-muted d-block mb-2">Jumlah Item</small>
                                            <h5 class="fw-bold">{{ $order->orderDetails->sum('qty') }} Tiket</h5>
                                        </div>

                                        <hr>

                                        @if ($order->voucher)
                                            <div class="mb-3">
                                                <small class="text-muted d-block mb-2">Voucher Diterapkan</small>
                                                <div class="alert alert-success mb-2" role="alert">
                                                    <small>
                                                        <strong>{{ $order->voucher->kode_voucher }}</strong><br>
                                                        Diskon: Rp {{ number_format($order->voucher->potongan_harga, 0, ',', '.') }}
                                                    </small>
                                                </div>
                                            </div>
                                            <hr>
                                        @endif

                                        <div>
                                            <small class="text-muted d-block mb-2">Total Pembayaran</small>
                                            <h4 class="fw-bold text-primary">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</h4>
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div>
                                    <a href="{{ route('admin.orders.export', $order->id) }}" class="btn btn-outline-primary w-100 mb-2" target="_blank">
                                        <i class="bx bx-download me-1"></i> Export PDF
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
