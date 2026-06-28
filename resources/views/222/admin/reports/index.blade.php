<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Laporan Admin - MotoGP™</title>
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
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="fw-bold mb-0"><i class="bx bx-bar-chart-alt-2 me-2"></i>Laporan MotoGP™</h4>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.reports.export.excel') }}" class="btn btn-success">
                                    <i class="bx bx-file me-1"></i> Export Excel
                                </a>
                                <a href="{{ route('admin.reports.export.pdf') }}" target="_blank" class="btn btn-danger">
                                    <i class="bx bx-printer me-1"></i> Cetak PDF
                                </a>
                            </div>
                        </div>

                        <!-- Laporan Penjualan per Event -->
                        <div class="card mb-5 shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center bg-label-primary py-3">
                                <h5 class="mb-0 fw-bold"><i class="bx bx-calendar-event me-2"></i>Laporan Tiket Terjual & Pendapatan per Event</h5>
                            </div>
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Event</th>
                                            <th class="text-center">Tiket Terjual</th>
                                            <th class="text-end">Total Pendapatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($eventReports as $report)
                                            <tr>
                                                <td><strong>{{ $report->nama_event }}</strong></td>
                                                <td class="text-center">
                                                    <span class="badge bg-label-info">{{ number_format($report->total_tiket) }} Tiket</span>
                                                </td>
                                                <td class="text-end fw-bold text-success">
                                                    Rp {{ number_format($report->total_pendapatan, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="text-center py-4 text-muted">Belum ada data tiket terjual.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Laporan Transaksi -->
                        <div class="card shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center bg-label-success py-3">
                                <h5 class="mb-0 fw-bold"><i class="bx bx-spreadsheet me-2"></i>Detail Semua Transaksi (Orders)</h5>
                            </div>
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID Order</th>
                                            <th>User</th>
                                            <th class="text-end">Total</th>
                                            <th>Voucher</th>
                                            <th class="text-center">Status</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @forelse($orders as $order)
                                            <tr>
                                                <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar avatar-xs me-2">
                                                            <span class="avatar-initial rounded-circle bg-label-dark">{{ strtoupper(substr($order->user->name ?? '?', 0, 1)) }}</span>
                                                        </div>
                                                        <span>{{ $order->user->name ?? 'User dihapus' }}</span>
                                                    </div>
                                                </td>
                                                <td class="text-end fw-bold">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                                <td>
                                                    @if($order->voucher)
                                                        <span class="badge bg-label-warning">{{ $order->voucher->kode_voucher }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $statusClass = match($order->status) {
                                                            'paid' => 'bg-success',
                                                            'completed' => 'bg-primary',
                                                            'pending' => 'bg-warning',
                                                            'cancelled' => 'bg-danger',
                                                            default => 'bg-secondary'
                                                        };
                                                    @endphp
                                                    <span class="badge {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                                </td>
                                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada transaksi ditemukan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer py-3">
                                {{ $orders->links() }}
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
