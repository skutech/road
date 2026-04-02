<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom border-light">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <x-application-logo class="d-inline-block align-text-top" style="height: 36px; width: auto;" />
        </a>

        <!-- Hamburger -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if(auth()->check() && auth()->user()->role->name !== 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                            href="{{ route('home') }}">
                            {{ __('Homepage') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}"
                            href="{{ route('about') }}">
                            {{ __('About') }}
                        </a>
                    </li>
                @endif

                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}"
                            href="{{ route('home') }}">
                            {{ __('Homepage') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}"
                            href="{{ route('about') }}">
                            {{ __('About') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">{{ __('Log in') }}</a>
                    </li>
                @endguest

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.create') ? 'active fw-bold' : '' }}"
                        href="{{ route('reports.create') }}">
                        {{ __('Report Road') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reports.public') ? 'active fw-bold' : '' }}"
                        href="{{ route('reports.public') }}">
                        {{ __('View Road Update') }}
                    </a>
                </li>

                @auth
                    @if(auth()->user()->role->name === 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.index') ? 'active fw-bold' : '' }}"
                                href="{{ route('reports.index') }}">
                                {{ __('Manage Roads') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users') ? 'active fw-bold' : '' }}"
                                href="{{ route('admin.users') }}">
                                {{ __('Manage Staff') }}
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                @auth
                    <!-- Settings Dropdown -->
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                {{ __('Profile') }}
                            </a>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                                                 this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </a>
                            </form>
                        </div>
                    </li>
                @else

                @endauth
            </ul>
        </div>
    </div>
</nav>