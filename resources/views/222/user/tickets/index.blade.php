<!doctype html>
<html lang="en" class="layout-wide" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Tiket Saya - MotoGP™</title>
    <link rel="icon" href="{{ asset('dist-landing/images/MotoGp.png') }}" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/fonts/iconify-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('dist-dashboard/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="{{ asset('dist-dashboard/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('dist-dashboard/assets/js/config.js') }}"></script>

    <style>
        /* ===========================
           BOARDING PASS TICKET STYLES
        =========================== */

        .tickets-page-wrapper {
            min-height: 100vh;
        }


        /* ===========================
           BOARDING PASS CARD
        =========================== */
        .boarding-pass {
            display: flex;
            border-radius: 16px;
            overflow: visible;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08), 0 1px 4px rgba(0,0,0,0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .boarding-pass:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12), 0 2px 8px rgba(0,0,0,0.07);
        }

        /* LEFT SECTION */
        .bp-left {
            flex: 1;
            background: #ffffff;
            border-radius: 16px 0 0 16px;
            padding: 1.5rem 1.75rem 0 1.75rem;
            position: relative;
            overflow: hidden;
            min-width: 0;
            border: 1px solid #e9ecef;
            border-right: none;
        }

        /* Notch cutout kiri */
        .bp-left::after {
            content: '';
            position: absolute;
            right: -16px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            background: var(--bs-body-bg, #f5f5f9);
            border-radius: 50%;
            z-index: 10;
        }

        /* Brand row */
        .bp-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .bp-brand-name {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #566a7f;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .bp-brand-name .brand-icon {
            width: 26px;
            height: 26px;
            background: #E1F5EE;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }

        .bp-eticket-badge {
            background: #E1F5EE;
            color: #0F6E56;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid #D0EDE6;
        }

        /* Event title */
        .bp-event-title {
            color: #2d2d2d;
            font-size: 1.25rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 0.35rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .bp-venue {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #0F6E56;
            font-size: 0.8rem;
            margin-bottom: 0.9rem;
        }

        /* Info chips */
        .bp-info-row {
            display: flex;
            gap: 8px;
            margin-bottom: 1rem;
            flex-wrap: wrap;
        }

        .bp-chip {
            background: #f4faf8;
            border: 1px solid #D0EDE6;
            border-radius: 10px;
            padding: 7px 13px;
            min-width: 80px;
        }

        .bp-chip-label {
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #a1a1b5;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .bp-chip-value {
            font-size: 0.82rem;
            font-weight: 700;
            color: #085041;
            display: block;
        }

        .bp-chip-value.gold {
            color: #0F6E56;
        }

        /* Passenger */
        .bp-passenger {
            margin-bottom: 1rem;
        }

        .bp-passenger-label {
            font-size: 0.58rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #a1a1b5;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .bp-passenger-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #2d2d2d;
        }

        /* Bottom gradient bar */
        .bp-bottom-bar {
            height: 5px;
            background: linear-gradient(90deg, #0F6E56, #1D9E75, #34d399);
            border-radius: 0 0 0 16px;
            margin: 0 -1.75rem;
        }

        /* CANCELLED OVERLAY */
        .bp-cancelled-overlay {
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px 0 0 16px;
            z-index: 5;
        }

        .bp-cancelled-stamp {
            border: 3px solid #ef4444;
            color: #ef4444;
            font-size: 1.5rem;
            font-weight: 900;
            letter-spacing: 4px;
            padding: 8px 24px;
            border-radius: 8px;
            transform: rotate(-15deg);
            text-transform: uppercase;
        }

        /* DIVIDER */
        .bp-divider {
            width: 0;
            position: relative;
            flex-shrink: 0;
        }

        .bp-divider::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 2px;
            height: 100%;
            border-left: 2px dashed #dee2e6;
        }

        /* RIGHT STUB */
        .bp-right {
            width: 210px;
            flex-shrink: 0;
            background: #f4faf8;
            border-radius: 0 16px 16px 0;
            padding: 1.3rem 1.1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            overflow: hidden;
            border: 1px solid #D0EDE6;
            border-left: none;
        }

        /* Notch cutout kanan */
        .bp-right::before {
            content: '';
            position: absolute;
            left: -16px;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            background: var(--bs-body-bg, #f5f5f9);
            border-radius: 50%;
            z-index: 10;
        }

        .bp-admit {
            font-size: 0.8rem;
            font-weight: 900;
            color: #0F6E56;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 0.65rem;
        }

        /* Barcode wrapper */
        .bp-barcode-wrap {
            background: #fff;
            border-radius: 8px;
            padding: 8px 10px 6px;
            width: 100%;
            text-align: center;
            margin-bottom: 0.75rem;
        }

        .bp-barcode-wrap img {
            width: 100%;
            height: 55px;
            object-fit: contain;
            display: block;
        }

        .bp-barcode-code {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.6rem;
            color: #374151;
            margin-top: 3px;
            word-break: break-all;
            line-height: 1.3;
        }

        /* Status badge */
        .bp-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            padding: 5px 12px;
            border-radius: 20px;
            margin-bottom: 0.75rem;
            width: 100%;
            justify-content: center;
        }

        .bp-status.checkin-yes {
            background: #d1fae5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .bp-status.checkin-no {
            background: #fef3c7;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .bp-status.checkin-cancel {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        /* Check-in time */
        .bp-checkin-time {
            font-size: 0.62rem;
            color: #a1a1b5;
            text-align: center;
            margin-bottom: 0.5rem;
        }

        /* Order ID */
        .bp-order-info {
            margin-top: auto;
            text-align: center;
        }

        .bp-order-label {
            font-size: 0.58rem;
            color: #a1a1b5;
            letter-spacing: 1px;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .bp-order-value {
            font-size: 0.8rem;
            font-weight: 700;
            color: #085041;
            font-family: 'JetBrains Mono', monospace;
        }

        /* ===========================
           EMPTY STATE
        =========================== */
        .empty-tickets {
            background: #fff;
            border-radius: 16px;
            padding: 4rem 2rem;
            text-align: center;
            border: 1px solid #e9ecef;
        }

        .empty-icon-wrap {
            width: 80px;
            height: 80px;
            background: #E1F5EE;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        /* ===========================
           RESPONSIVE
        =========================== */
        @media (max-width: 640px) {
            .boarding-pass { flex-direction: column; }
            .bp-left { border-radius: 16px 16px 0 0; border-right: 1px solid #e9ecef; border-bottom: none; }
            .bp-left::after { right: 50%; top: auto; bottom: -16px; transform: translateX(50%); }
            .bp-divider::before { width: 100%; height: 2px; top: 50%; left: 0; border-left: none; border-top: 2px dashed #dee2e6; transform: translateY(-50%); }
            .bp-right { width: 100%; border-radius: 0 0 16px 16px; border-left: 1px solid #e9ecef; border-top: none; }
            .bp-right::before { left: 50%; top: -16px; transform: translateX(-50%); }
            .bp-cancelled-overlay { border-radius: 16px 16px 0 0; }
            .bp-bottom-bar { border-radius: 0; }
            .bp-event-title { font-size: 1.1rem; }
        }
    </style>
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

                <div class="content-wrapper tickets-page-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">

                        {{-- Page Header --}}
                        <div class="mb-4">
                            <h4 class="fw-bold mb-1">
                                <i class="bx bx-receipt me-2"></i>Tiket Saya
                            </h4>
                            <p class="text-muted mb-0">Daftar e-tiket Anda. Tunjukkan barcode kepada petugas saat check-in.</p>
                        </div>

                        @if ($tickets->count() > 0)

                            @foreach ($tickets as $ticket)
                                @php
                                    $orderDetail = $ticket->orderDetail ?? null;
                                    $tiket       = $orderDetail->tiket ?? null;
                                    $event       = $tiket->event ?? null;
                                    $tiketType   = $tiket->jenis_tiket ?? '-';
                                    $orderObj    = $orderDetail->order ?? null;
                                    $orderStatus = $orderObj->status ?? null;
                                    $isCancelled = in_array($orderStatus, ['cancel', 'cancelled']);
                                    $orderId     = $orderObj ? '#' . str_pad($orderObj->id, 6, '0', STR_PAD_LEFT) : '-';

                                    // Barcode
                                    $generator   = new Picqer\Barcode\BarcodeGeneratorPNG();
                                    $barcodeB64  = base64_encode($generator->getBarcode($ticket->kode_tiket, $generator::TYPE_CODE_128));

                                    // Event details
                                    $eventName   = $event->nama_event ?? 'Unknown Event';
                                    $venueName   = $event->venue->nama_venue ?? '-';
                                    $eventDate   = isset($event->tanggal) ? \Carbon\Carbon::parse($event->tanggal)->translatedFormat('d M Y') : '-';
                                    $eventDay    = isset($event->tanggal) ? \Carbon\Carbon::parse($event->tanggal)->translatedFormat('l') : '-';
                                @endphp

                                <div class="boarding-pass">

                                    {{-- LEFT SECTION --}}
                                    <div class="bp-left">

                                        {{-- Cancelled overlay --}}
                                        @if($isCancelled)
                                            <div class="bp-cancelled-overlay">
                                                <div class="bp-cancelled-stamp">Dibatalkan</div>
                                            </div>
                                        @endif

                                        {{-- Brand row --}}
                                        <div class="bp-brand">
                                            <div class="bp-brand-name">
                                                <div class="brand-icon"><i class="bx bxs-star" style="color: #0F6E56; font-size: 1rem;"></i></div>
                                                MotoGP™
                                            </div>
                                            <span class="bp-eticket-badge">E-TICKET</span>
                                        </div>

                                        {{-- Event name --}}
                                        <div class="bp-event-title">{{ $eventName }}</div>

                                        {{-- Venue --}}
                                        <div class="bp-venue">
                                            <i class="bx bx-map-pin" style="font-size:0.85rem;"></i>
                                            {{ $venueName }}
                                        </div>

                                        {{-- Info chips --}}
                                        <div class="bp-info-row">
                                            <div class="bp-chip">
                                                <span class="bp-chip-label">Tanggal</span>
                                                <span class="bp-chip-value">{{ $eventDate }}</span>
                                            </div>
                                            <div class="bp-chip">
                                                <span class="bp-chip-label">Hari</span>
                                                <span class="bp-chip-value">{{ $eventDay }}</span>
                                            </div>
                                            <div class="bp-chip">
                                                <span class="bp-chip-label">Jenis</span>
                                                <span class="bp-chip-value gold">{{ $tiketType }}</span>
                                            </div>
                                        </div>

                                        {{-- Passenger --}}
                                        <div class="bp-passenger">
                                            <span class="bp-passenger-label">Pemegang</span>
                                            <span class="bp-passenger-name">{{ session('user_name') }}</span>
                                        </div>

                                        {{-- Bottom gradient bar --}}
                                        <div class="bp-bottom-bar"></div>
                                    </div>

                                    {{-- DIVIDER --}}
                                    <div class="bp-divider"></div>

                                    {{-- RIGHT STUB --}}
                                    <div class="bp-right">
                                        <div class="bp-admit">Admit One</div>

                                        {{-- Barcode --}}
                                        @if(!$isCancelled)
                                            <div class="bp-barcode-wrap">
                                                <img src="data:image/png;base64,{{ $barcodeB64 }}" alt="Barcode Tiket" />
                                                <div class="bp-barcode-code">{{ $ticket->kode_tiket }}</div>
                                            </div>
                                        @else
                                            <div class="bp-barcode-wrap" style="opacity:0.4;">
                                                <img src="data:image/png;base64,{{ $barcodeB64 }}" alt="Barcode Tiket" />
                                                <div class="bp-barcode-code">{{ $ticket->kode_tiket }}</div>
                                            </div>
                                        @endif

                                        {{-- Status --}}
                                        @if($isCancelled)
                                            <div class="bp-status checkin-cancel">
                                                <i class="bx bx-x-circle"></i> Dibatalkan
                                            </div>
                                        @elseif($ticket->status_checkin === 'sudah')
                                            <div class="bp-status checkin-yes">
                                                <i class="bx bx-check-circle"></i> Sudah Check-in
                                            </div>
                                        @else
                                            <div class="bp-status checkin-no">
                                                <i class="bx bx-time-five"></i> Belum Check-in
                                            </div>
                                        @endif

                                        {{-- Check-in time (if done) --}}
                                        @if($ticket->status_checkin === 'sudah' && $ticket->waktu_checkin)
                                            <div class="bp-checkin-time">
                                                {{ $ticket->waktu_checkin->format('d M Y H:i') }}
                                            </div>
                                        @endif

                                        {{-- Order ID --}}
                                        <div class="bp-order-info">
                                            <span class="bp-order-label">Order</span>
                                            <span class="bp-order-value">{{ $orderId }}</span>
                                        </div>
                                    </div>

                                </div>{{-- end .boarding-pass --}}
                            @endforeach

                            {{-- Pagination --}}
                            <div class="d-flex justify-content-center mt-2">
                                {{ $tickets->links() }}
                            </div>

                        @else
                            {{-- Empty state --}}
                            <div class="empty-tickets">
                                <div class="empty-icon-wrap">
                                    <i class="bx bx-receipt" style="font-size: 2.5rem; color: #7367f0;"></i>
                                </div>
                                <h5 class="text-dark fw-bold">Belum Ada Tiket</h5>
                                <p class="text-muted mb-3">
                                    Anda belum memiliki tiket. Yuk pesan event dulu!
                                </p>
                                <a href="{{ route('user.events.index') }}" class="btn btn-primary">
                                    <i class="bx bx-calendar me-1"></i> Lihat Event
                                </a>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    @include('components.sweet-alert')
</body>
</html>
