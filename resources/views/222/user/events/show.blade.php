<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>{{ $event->nama_event }} - MotoGP™</title>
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
                        <!-- Back Button -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <a href="{{ route('user.events.index') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bx bx-arrow-back me-2"></i>
                                    Kembali ke Daftar Event
                                </a>
                            </div>
                        </div>

                        <!-- Event Header Section -->
                        <div class="row mb-5">
                            <div class="col-md-8">
                                <!-- Event Image -->
                                @if ($event->gambar)
                                    <div class="card mb-4 border-0 overflow-hidden" style="border-radius: 0.5rem;">
                                        <img src="{{ asset('storage/' . $event->gambar) }}" class="card-img" alt="{{ $event->nama_event }}" style="height: 400px; object-fit: cover;">
                                    </div>
                                @else
                                    <div class="card mb-4 border-0 bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                                        <i class="bx bx-image-add text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif

                                <!-- Event Description -->
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3">Deskripsi Event</h5>
                                        <p class="card-text text-muted" style="line-height: 1.8;">
                                            {{ $event->deskripsi }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <!-- Event Info Card -->
                                <div class="card mb-4 border-primary border-2">
                                    <div class="card-body">
                                        <h5 class="card-title mb-4">Informasi Event</h5>

                                        <!-- Event Name -->
                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">Nama Event</small>
                                            <h6 class="fw-bold">{{ $event->nama_event }}</h6>
                                        </div>

                                        <!-- Venue -->
                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">
                                                <i class="bx bx-map me-1"></i>Venue
                                            </small>
                                            <div class="d-flex align-items-start">
                                                <div>
                                                    <h6 class="fw-bold mb-1">{{ $event->venue->nama_venue ?? 'Venue tidak tersedia' }}</h6>
                                                    <small class="text-muted">Kapasitas: {{ number_format($event->venue->kapasitas) }} orang</small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Date -->
                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">
                                                <i class="bx bx-calendar me-1"></i>Tanggal Event
                                            </small>
                                            <h6 class="fw-bold">{{ \Carbon\Carbon::parse($event->tanggal)->isoFormat('D MMMM Y') }}</h6>
                                        </div>

                                        <hr>
                                        <!-- Total Tiket -->
                                        <div class="mb-4">
                                            <small class="text-muted d-block mb-1">Jenis Tiket Tersedia</small>
                                            <h4 class="fw-bold text-primary">{{ $event->tikets->count() }}</h4>
                                        </div>

                                        <!-- Total Kuota -->
                                        @if ($event->tikets->count() > 0)
                                            <div class="mb-4">
                                                <small class="text-muted d-block mb-1">Total Kuota Tiket</small>
                                                <h4 class="fw-bold text-success">{{ $event->tikets->sum('kuota') }}</h4>
                                            </div>
                                        @endif

                                        <!-- Harga Range -->
                                        @if ($event->tikets->count() > 0)
                                            <div class="mb-4">
                                                <small class="text-muted d-block mb-1">Kisaran Harga</small>
                                                <h6 class="fw-bold">
                                                    Rp {{ number_format($event->tikets->min('harga'), 0, ',', '.') }} - Rp {{ number_format($event->tikets->max('harga'), 0, ',', '.') }}
                                                </h6>
                                            </div>
                                        @endif

                                        <hr>

                                         <!-- Status & Checkout -->
                                         @php
                                             $isEventExpired = \Carbon\Carbon::parse($event->tanggal)->isPast() && !\Carbon\Carbon::parse($event->tanggal)->isToday();
                                         @endphp

                                         @if($isEventExpired)
                                             <div class="alert alert-danger mb-4 py-2" role="alert">
                                                 <i class="bx bx-error me-2"></i>
                                                 <small class="fw-bold">Maaf, event ini sudah berakhir.</small>
                                             </div>
                                             <button class="btn btn-secondary w-100" disabled>
                                                 <i class="bx bx-calendar-x me-1"></i> Event Berakhir
                                             </button>
                                         @elseif ($event->tikets->count() > 0)
                                             <a href="{{ route('user.events.checkout', $event->id) }}" class="btn btn-primary w-100">
                                                 <i class="bx bx-shopping-bag me-1"></i> Checkout Sekarang
                                             </a>
                                         @else
                                             <button class="btn btn-secondary w-100" disabled>
                                                 <i class="bx bx-shopping-bag me-1"></i> Tiket Tidak Tersedia
                                             </button>
                                         @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tiket Section -->
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="fw-bold mb-4">Daftar Tiket yang Tersedia</h5>

                                @if ($event->tikets->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Jenis Tiket</th>
                                                    <th class="text-end">Harga</th>
                                                    <th class="text-center">Sisa Kuota</th>
                                                    <th class="text-center">Status</th>
                                                    <th class="text-center">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($event->tikets as $tiket)
                                                    <tr>
                                                        <td>
                                                            <div class="fw-bold text-dark">{{ $tiket->jenis_tiket }}</div>
                                                        </td>
                                                        <td class="text-end">
                                                            <span class="fw-bold text-primary">Rp {{ number_format($tiket->harga, 0, ',', '.') }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-label-info">{{ $tiket->kuota }}</span>
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($tiket->kuota > 0)
                                                                <span class="badge bg-success">Tersedia</span>
                                                            @else
                                                                <span class="badge bg-danger">Habis</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($tiket->kuota > 0)
                                                                <button class="btn btn-sm btn-primary" onclick="alert('Gunakan tombol checkout untuk memesan tiket')">
                                                                    <i class="bx bx-plus me-1"></i>
                                                                    Pesan
                                                                </button>
                                                            @else
                                                                <button class="btn btn-sm btn-secondary" disabled>
                                                                    Habis
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info" role="alert">
                                        <i class="bx bx-info-circle me-2"></i>
                                        Belum ada tiket yang tersedia untuk event ini.
                                    </div>
                                @endif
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
