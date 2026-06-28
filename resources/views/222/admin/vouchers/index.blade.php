<!doctype html>
<html lang="en" class="layout-wide customizer-hide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Manajemen Voucher - MotoGP™</title>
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
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
    <style>
        .dataTables_wrapper .dataTables_paginate .paginate_button { padding: 0; }
        .dataTables_wrapper .dataTables_filter { margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            @include('222.admin.events.partials.sidebar')
            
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
                            <div class="col-md-8">
                                <h4 class="fw-bold">Manajemen Voucher</h4>
                            </div>
                            <div class="col-md-4 text-end">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createVoucherModal">
                                    <i class="bx bx-plus me-2"></i>Tambah Voucher
                                </button>
                            </div>
                        </div>


                        <div class="card p-3">
                            <div class="table-responsive text-nowrap">
                                <table class="table table-hover" id="datatable-vouchers">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Voucher</th>
                                            <th>Potongan Harga</th>
                                            <th>Stok</th>
                                            <th>Status</th>
                                            <th>Masa Berlaku</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                                        @forelse($vouchers as $voucher)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><strong>{{ $voucher->kode_voucher }}</strong></td>
                                                <td>Rp {{ number_format($voucher->potongan_harga, 0, ',', '.') }}</td>
                                                <td>{{ $voucher->stok }}</td>
                                                <td>
                                                    @if($voucher->is_aktif)
                                                        <span class="badge bg-label-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-label-danger">Tidak Aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <small>
                                                        @if($voucher->tanggal_mulai && $voucher->tanggal_berakhir)
                                                            {{ \Carbon\Carbon::parse($voucher->tanggal_mulai)->format('d/m/Y H:i') }} - <br>
                                                            {{ \Carbon\Carbon::parse($voucher->tanggal_berakhir)->format('d/m/Y H:i') }}
                                                        @else
                                                            <i class="text-muted">Tanpa Batas Waktu</i>
                                                        @endif
                                                    </small>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editVoucherModal{{ $voucher->id }}" title="Edit">
                                                        <i class="bx bx-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('deleteForm{{ $voucher->id }}', 'Apakah Anda yakin ingin menghapus voucher ini?')" title="Hapus">
                                                        <i class="bx bx-trash"></i> Hapus
                                                    </button>
                                                    <form id="deleteForm{{ $voucher->id }}" action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <i class="bx bx-gift bx-lg text-muted mb-3"></i>
                                                    <p class="text-muted">Tidak ada data voucher</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('222.admin.vouchers.partials.create-modal')
    @include('222.admin.vouchers.partials.edit-modal')

    <script src="{{ asset('dist-dashboard/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/main.js') }}"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#datatable-vouchers').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
                },
                "pageLength": 10,
                "ordering": false
            });
        });
    </script>

    @include('components.sweet-alert')
</body>
</html>
