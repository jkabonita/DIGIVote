<nav class="navbar navbar-expand-xl navbar-light bg-white border-bottom py-2">
    <div class="container">
        <a class="navbar-brand fw-semibold fs-6 d-xl-none lh-1 d-inline-flex align-items-center gap-2 me-auto" href="{{ route('dashboard') }}">
            <img src="{{ asset('logo/image_345de637.png') }}" alt="{{ config('app.name') }} logo" style="height: 40px; width: auto;">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#digivoNavbar" aria-controls="digivoNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="digivoNavbar">
            {{-- Mobile/tablet layout (< xl) --}}
            <div class="d-xl-none w-100 pt-2">
                <ul class="navbar-nav mb-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('elections.*') ? 'active' : '' }}" href="{{ route('elections.index') }}">Vote</a>
                    </li>

                    @if (Auth::user()?->role === 'admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ request()->routeIs('admin.elections.*') ? 'active' : '' }}" href="{{ route('admin.elections.index') }}">Elections</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.positions.*') ? 'active' : '' }}" href="{{ route('admin.positions.index') }}">Positions</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}" href="{{ route('admin.candidates.index') }}">Candidates</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.party-lists.*') ? 'active' : '' }}" href="{{ route('admin.party-lists.index') }}">Party Lists</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.platforms.*') ? 'active' : '' }}" href="{{ route('admin.platforms.index') }}">Platforms</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.colleges.*') ? 'active' : '' }}" href="{{ route('admin.colleges.index') }}">Colleges</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('admin.user-lists.*') ? 'active' : '' }}" href="{{ route('admin.user-lists.index') }}">Enrollment Lists</a></li>
                            </ul>
                        </li>
                    @endif
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 border-top pt-3">
                    @auth
                        <div class="text-muted small text-truncate flex-grow-1" style="min-width: 0;">{{ Auth::user()->username ?? Auth::user()->email }}</div>
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('profile.edit') }}">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger" type="submit">Log out</button>
                        </form>
                    @endauth
                </div>
            </div>

            {{-- Desktop layout (>= xl): 3-column grid with centered nav --}}
            <div class="d-none d-xl-grid digivo-navgrid w-100">
                <div class="digivo-nav-left">
                    <a class="navbar-brand fw-semibold fs-6 m-0 lh-1 d-inline-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                        <img src="{{ asset('logo/image_345de637.png') }}" alt="{{ config('app.name') }} logo" style="height: 38px; width: auto;">
                    </a>
                </div>

                <div class="digivo-nav-center">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('elections.*') ? 'active' : '' }}" href="{{ route('elections.index') }}">Vote</a>
                        </li>

                        @if (Auth::user()?->role === 'admin')
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Admin
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.elections.*') ? 'active' : '' }}" href="{{ route('admin.elections.index') }}">Elections</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.positions.*') ? 'active' : '' }}" href="{{ route('admin.positions.index') }}">Positions</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}" href="{{ route('admin.candidates.index') }}">Candidates</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.party-lists.*') ? 'active' : '' }}" href="{{ route('admin.party-lists.index') }}">Party Lists</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.platforms.*') ? 'active' : '' }}" href="{{ route('admin.platforms.index') }}">Platforms</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.colleges.*') ? 'active' : '' }}" href="{{ route('admin.colleges.index') }}">Colleges</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Users</a></li>
                                    <li><a class="dropdown-item {{ request()->routeIs('admin.user-lists.*') ? 'active' : '' }}" href="{{ route('admin.user-lists.index') }}">Enrollment Lists</a></li>
                                </ul>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="digivo-nav-right">
                    <div class="d-flex align-items-center gap-2">
                        @auth
                            <div class="text-muted small text-truncate" style="max-width: 12rem;">{{ Auth::user()->username ?? Auth::user()->email }}</div>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('profile.edit') }}">Profile</a>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit">Log out</button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
