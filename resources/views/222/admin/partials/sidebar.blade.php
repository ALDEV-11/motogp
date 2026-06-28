<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
                        <img src="{{ asset('dist-landing/images/MotoGp.png') }}" alt="MotoGP Logo" style="height: 35px; width: auto;">
                        <span class="app-brand-text demo menu-text fw-bold ms-2" style="text-transform: none; letter-spacing: -1px;">Admin</span>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.dashboard' ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.heros.index' || Route::currentRouteName() === 'admin.heros.create' || Route::currentRouteName() === 'admin.heros.edit' ? 'active' : '' }}">
                        <a href="{{ route('admin.heros.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-image"></i>
                            <div>Hero Section</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.venues.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.venues.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-map"></i>
                            <div>Manajemen Venue</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.events.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.events.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-calendar"></i>
                            <div>Manajemen Event</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.tikets.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.tikets.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-receipt"></i>
                            <div>Manajemen Tiket</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.orders.index' || Route::currentRouteName() === 'admin.orders.show' ? 'active' : '' }}">
                        <a href="{{ route('admin.orders.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-shopping-bag"></i>
                            <div>Manajemen Order</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.checkin.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.checkin.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-check-double"></i>
                            <div>Check-in Tiket</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.vouchers.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.vouchers.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-gift"></i>
                            <div>Manajemen Voucher</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'admin.reports.index' ? 'active' : '' }}">
                        <a href="{{ route('admin.reports.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-bar-chart-alt-2"></i>
                            <div>Laporan Penjualan</div>
                        </a>
                    </li>
                </ul>
            </aside>