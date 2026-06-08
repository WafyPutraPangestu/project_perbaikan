<div>
    <nav class="navbar">
        <div class="navbar__inner">

            {{-- Logo --}}
            <a href="{{ route('home') }}" wire:navigate class="navbar__logo">
                FIXIT
            </a>

            {{-- Desktop Navigation --}}
            <ul class="navbar__nav">

                <li>
                    <a href="{{ route('home') }}" wire:navigate
                        class="navbar__link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>
                </li>

                @can('admin')
                    <li>
                        <a href="{{ route('admin.admin.dashboard') }}" wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tiket.index') }} "wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Manajemen
                            Tiket</a>
                    </li>
                    <li>
                        <a href="{{ route('admin.user.index') }}" wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                            Users
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.asset.index') }}" wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.asset.*') ? 'active' : '' }}">
                            Assets
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.komponen.index') }}" wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.komponen.*') ? 'active' : '' }}">
                            Komponen
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('admin.brand.index') }}" wire:navigate
                            class="navbar__link {{ request()->routeIs('admin.brand.*') ? 'active' : '' }}">
                            Brand
                        </a>
                    </li>
                @endcan

                @can('user')
                    <li>
                        <a href="{{ route('user.asset.index') }}" wire:navigate class="navbar__link">
                            My Assets
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('user.ticket.index') }}" wire:navigate class="navbar__link">
                            My Tickets
                        </a>
                    </li>
                @endcan

                @can('teknisi')
                    <li>
                        <a href="{{ route('technician.tiket.index') }}" wire:navigate class="navbar__link">
                            Assigned Tickets
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('technician.tiket.history') }}" wire:navigate class="navbar__link">
                            History Perbaikan
                        </a>
                    </li>
                @endcan

            </ul>

            {{-- Right Actions --}}
            <div class="navbar__actions">

                @auth
                    <form wire:submit.prevent="logout">
                        <button type="submit" class="btn btn-outline btn-sm">
                            Logout
                        </button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" wire:navigate class="btn btn-primary btn-sm">
                        Login
                    </a>
                @endguest

                {{-- Mobile Toggle --}}
                <button type="button" class="navbar__hamburger"
                    onclick="document.getElementById('mobileMenu').classList.toggle('open')">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>

        </div>
    </nav>

    {{-- Mobile Menu --}}
    <div id="mobileMenu" class="navbar__mobile-menu">

        <a href="{{ route('home') }}" wire:navigate
            class="navbar__mobile-link {{ request()->routeIs('home') ? 'active' : '' }}">
            Home
        </a>

        @can('admin')
            <a href="{{ route('admin.user.index') }}" wire:navigate
                class="navbar__mobile-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
                Users
            </a>

            <a href="{{ route('admin.asset.index') }}" wire:navigate
                class="navbar__mobile-link {{ request()->routeIs('admin.asset.*') ? 'active' : '' }}">
                Assets
            </a>

            <a href="{{ route('admin.komponen.index') }}" wire:navigate
                class="navbar__mobile-link {{ request()->routeIs('admin.komponen.*') ? 'active' : '' }}">
                Komponen
            </a>

            <a href="{{ route('admin.brand.index') }}" wire:navigate
                class="navbar__mobile-link {{ request()->routeIs('admin.brand.*') ? 'active' : '' }}">
                Brand
            </a>
        @endcan

        @can('user')
            <a href="#" wire:navigate class="navbar__mobile-link">
                My Assets
            </a>

            <a href="#" wire:navigate class="navbar__mobile-link">
                My Tickets
            </a>
        @endcan

        @can('teknisi')
            <a href="#" wire:navigate class="navbar__mobile-link">
                Assigned Tickets
            </a>

            <a href="#" wire:navigate class="navbar__mobile-link">
                Stock Komponen
            </a>
        @endcan

    </div>
</div>
