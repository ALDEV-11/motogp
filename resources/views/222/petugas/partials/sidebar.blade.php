<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('petugas.dashboard') }}" class="app-brand-link">
            <img src="{{ asset('dist-landing/images/MotoGp.png') }}" alt="MotoGP Logo" style="height: 35px; width: auto;">
            <span class="app-brand-text demo menu-text fw-bold ms-2" style="text-transform: none; letter-spacing: -1px;">Petugas</span>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ Route::currentRouteName() === 'petugas.dashboard' ? 'active' : '' }}">
            <a href="{{ route('petugas.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home"></i>
                <div>Dashboard Stats</div>
            </a>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'petugas.scan' ? 'active' : '' }}">
            <a href="{{ route('petugas.scan') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-qr-scan"></i>
                <div>Scan Tiket</div>
            </a>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'petugas.checkin.index' ? 'active' : '' }}">
            <a href="{{ route('petugas.checkin.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-search"></i>
                <div>Check-in Manual</div>
            </a>
        </li>
        <li class="menu-item {{ Route::currentRouteName() === 'petugas.attendance' ? 'active' : '' }}">
            <a href="{{ route('petugas.attendance') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-list-ul"></i>
                <div>Daftar Kehadiran</div>
            </a>
        </li>
    </ul>
</aside>
