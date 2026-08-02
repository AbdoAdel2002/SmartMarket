<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-3" style="background-color: #111827 !important;">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('login') }}">
            <i class="bi bi-layers-fill text-primary" style="font-size: 1.5rem; color: var(--primary-brand) !important;"></i>
            <span>Product<span class="text-white-50">Auth</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-3 mt-lg-0">
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.*') ? 'active text-white' : '' }}" href="{{ route('shop.index') }}">
                            <i class="bi bi-grid-1x2-fill me-1"></i> Shop
                        </a>
                    </li>
                    @if(Auth::user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('filament.admin.pages.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i> Admin
                            </a>
                        </li>
                    @endif
                    
                    <li class="nav-item border-start border-secondary mx-2 d-none d-lg-block" style="height: 24px;"></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.9rem;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="fw-medium">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3" aria-labelledby="userDropdown">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" type="submit">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'text-white fw-medium' : '' }}" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-primary btn-sm px-4 py-2 fw-medium w-100" href="{{ route('register') }}">
                            Create Account
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

