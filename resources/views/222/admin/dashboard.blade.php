<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Admin Dashboard - MotoGP™</title>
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
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h4 class="fw-bold mb-4">Selamat datang, {{ session('user_name') }}! 👋</h4>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title text-muted mb-1">Total Users</h6>
                                                <h4 class="card-text fw-bold mb-0">{{ number_format($totalUsers) }}</h4>
                                            </div>
                                            <div class="avatar avatar-md">
                                                <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user bx-sm"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title text-muted mb-1">Total Orders</h6>
                                                <h4 class="card-text fw-bold mb-0">{{ number_format($totalOrders) }}</h4>
                                            </div>
                                            <div class="avatar avatar-md">
                                                <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-list-check bx-sm"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title text-muted mb-1">Paid Orders</h6>
                                                <h4 class="card-text fw-bold mb-0">{{ number_format($totalPaidOrders) }}</h4>
                                            </div>
                                            <div class="avatar avatar-md">
                                                <span class="avatar-initial rounded bg-label-success"><i class="bx bx-check-circle bx-sm"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="card-title text-muted mb-1">Total Revenue</h6>
                                                <h4 class="card-text fw-bold mb-0 text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                                            </div>
                                            <div class="avatar avatar-md">
                                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-wallet bx-sm"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- 5 Event Terbaru -->
                            <div class="col-md-8 mb-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3">
                                        <h5 class="mb-0 fw-bold"><i class="bx bx-calendar-event me-2 text-primary"></i>5 Event Terbaru</h5>
                                    </div>
                                    <div class="table-responsive text-nowrap">
                                        <table class="table table-hover border-top-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Nama Event</th>
                                                    <th>Tanggal & Waktu</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table-border-bottom-0">
                                                @forelse($latestEvents as $event)
                                                    <tr>
                                                        <td><strong>{{ $event->nama_event }}</strong></td>
                                                        <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d M Y') }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada event terdaftar.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer text-center pt-3 pb-2">
                                        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Event</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Pie Chart Order Status -->
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <div class="card-header d-flex justify-content-between align-items-center border-bottom pb-3">
                                        <h5 class="mb-0 fw-bold"><i class="bx bx-pie-chart-alt-2 me-2 text-warning"></i>Status Order</h5>
                                    </div>
                                    <div class="card-body d-flex align-items-center justify-content-center pt-4">
                                        @if(count($chartData) > 0)
                                            <canvas id="orderStatusChart" style="max-height: 280px; width: 100%;"></canvas>
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="bx bx-chart bx-lg mb-3"></i>
                                                <p>Belum ada data transaksi.</p>
                                            </div>
                                        @endif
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if(count($chartData) > 0)
                var ctx = document.getElementById('orderStatusChart').getContext('2d');
                var chartLabels = {!! json_encode($chartLabels) !!};
                var chartData = {!! json_encode($chartData) !!};
                
                var backgroundColors = chartLabels.map(function(label) {
                    switch(label.toLowerCase()) {
                        case 'paid': return '#71dd37'; // success
                        case 'completed': return '#696cff'; // primary
                        case 'pending': return '#ffab00'; // warning
                        case 'cancelled': return '#ff3e1d'; // danger
                        default: return '#8592a3'; // secondary
                    }
                });

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            data: chartData,
                            backgroundColor: backgroundColors,
                            borderWidth: 1,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    font: {
                                        family: "'Public Sans', sans-serif",
                                        size: 13
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        var label = context.label || '';
                                        if (label) {
                                            label += ': ';
                                        }
                                        if (context.parsed !== null) {
                                            label += context.parsed + ' order';
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            @endif
        });
    </script>
    @include('components.sweet-alert')
</body>
