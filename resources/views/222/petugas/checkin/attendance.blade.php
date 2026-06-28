<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Daftar Kehadiran - MotoGP™</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
    <script src="{{ asset('dist-dashboard/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('222.petugas.partials.sidebar')

            <div class="layout-page">
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached bg-navbar-light" data-bs-theme="light">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                            <i class="bx bx-menu bx-sm"></i>
                        </a>
                    </div>
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle bg-label-warning">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <span class="avatar-initial rounded-circle bg-label-warning">{{ strtoupper(substr(session('user_name'), 0, 1)) }}</span>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block">{{ session('user_name') }}</span>
                                                    <small class="text-muted">Petugas</small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    <li>
                                        <form method="POST" action="{{ route('auth.logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bx bx-power-off me-2"></i>
                                                <span class="align-middle">Log Out</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                            <!--/ User -->
                        </ul>
                    </div>
                </nav>

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Petugas /</span> Daftar Kehadiran</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form action="{{ route('petugas.attendance') }}" method="GET" id="filterForm">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <label class="form-label">Filter Status</label>
                                            <select name="status" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                                <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua</option>
                                                <option value="sudah" {{ $status == 'sudah' ? 'selected' : '' }}>Sudah Check-in</option>
                                                <option value="belum" {{ $status == 'belum' ? 'selected' : '' }}>Belum Check-in</option>
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card">
                            <h5 class="card-header">Data Kehadiran</h5>
                            <div class="table-responsive text-nowrap">
                                <table class="table table-striped" id="attendance-table">
                                    <thead>
                                        <tr>
                                            <th>Waktu Scan</th>
                                            <th>Pengunjung</th>
                                            <th>Event & Jenis Tiket</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @forelse($attendees as $attendee)
                                            <tr>
                                                <td>
                                                    @if($attendee->status_checkin === 'sudah')
                                                        <span class="fw-bold">{{ $attendee->waktu_checkin?->format('H:i:s') ?? '-' }}</span>
                                                        <br><small class="text-muted">{{ $attendee->waktu_checkin?->format('d/m/Y') ?? '-' }}</small>
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @php
                                                            $user = $attendee->orderDetail?->order?->user;
                                                            $avatar = $user && $user->name ? strtoupper(substr($user->name, 0, 1)) : '?';
                                                        @endphp
                                                        <span class="avatar avatar-sm rounded-circle bg-label-primary text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;font-size:1.1rem;">
                                                            {{ $avatar }}
                                                        </span>
                                                        <div class="d-flex flex-column ms-2">
                                                            <span class="fw-bold">{{ $user->name ?? 'N/A' }}</span>
                                                            <small class="text-muted">{{ $user->email ?? 'N/A' }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-column">
                                                        <span>{{ $attendee->orderDetail?->tiket?->event?->nama_event ?? 'N/A' }}</span>
                                                        <span class="badge bg-label-info w-px-100">{{ $attendee->orderDetail?->tiket?->jenis_tiket ?? 'N/A' }}</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($attendee->status_checkin === 'sudah')
                                                        <span class="badge bg-label-success">Hadir</span>
                                                    @else
                                                        <span class="badge bg-label-warning">Belum Hadir</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-4">Tidak ada data kehadiran ditemukan.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer" id="laravel-pagination">
                                {{ $attendees->links() }}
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
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            var table = $('#attendance-table').DataTable({
                "paging": true,
                "lengthMenu": [10, 25, 50, 100],
                "info": true,
                "ordering": false,
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ entri",
                    "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Berikutnya",
                        "previous": "Sebelumnya"
                    },
                    "zeroRecords": "Tidak ada data ditemukan"
                }
            });
            // Sembunyikan pagination Laravel jika DataTables aktif
            $('#laravel-pagination').hide();
        });
    </script>
</body>
</html>
