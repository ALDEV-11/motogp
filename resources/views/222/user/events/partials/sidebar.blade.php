 <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="{{ route('user.dashboard') }}" class="app-brand-link">
                        <img src="{{ asset('dist-landing/images/MotoGp.png') }}" alt="MotoGP Logo" style="height: 35px; width: auto;">
                        <span class="app-brand-text demo menu-text fw-bold ms-2" style="text-transform: none; letter-spacing: -1px;">MotoGP™</span>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item {{ Route::currentRouteName() === 'user.dashboard' ? 'active' : '' }}">
                        <a href="{{ route('user.dashboard') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-home"></i>
                            <div data-i18n="Dashboard">Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'user.events.index' || Route::currentRouteName() === 'user.events.show' ? 'active' : '' }}">
                        <a href="{{ route('user.events.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-calendar"></i>
                            <div data-i18n="Events">Daftar Event</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'user.orders.index' || Route::currentRouteName() === 'user.orders.show' || Route::currentRouteName() === 'user.orders.success' ? 'active' : '' }}">
                        <a href="{{ route('user.orders.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-list-check"></i>
                            <div data-i18n="My Orders">Pesanan Saya</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Route::currentRouteName() === 'user.tickets.index' ? 'active' : '' }}">
                        <a href="{{ route('user.tickets.index') }}" class="menu-link">
                            <i class="menu-icon tf-icons bx bx-receipt"></i>
                            <div data-i18n="My Tickets">Tiket Saya</div>
                        </a>
                    </li>
                </ul>
            </aside>