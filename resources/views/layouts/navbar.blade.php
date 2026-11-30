@php
    $menus = [
        ['Dashboard', 'home', 'home'],
        ['Kategori', 'categories.index', 'categories.*'],
        ['Supplier', 'suppliers.index', 'suppliers.*'],
        ['Buah', 'fruits.index', 'fruits.*'],
        ['Pembelian', 'purchases.index', 'purchases.*'],
        ['Penjualan', 'sales.index', 'sales.*'],
    ];
@endphp

<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="bi bi-basket2"></i> Kelola Buah
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMenu" aria-controls="navbarMenu"
                aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @foreach ($menus as [$label, $routeName, $pattern])
                        {{-- Route::has() mencegah error kalau route belum dibuat --}}
                        @if (Route::has($routeName))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs($pattern) ? 'active fw-semibold' : '' }}"
                                   href="{{ route($routeName) }}">{{ $label }}</a>
                            </li>
                        @endif
                    @endforeach
                </ul>

                <div class="dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" role="button"
                       data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            {{-- Logout harus POST + @csrf --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                <ul class="navbar-nav ms-auto">
                    @if (Route::has('login'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endif
                </ul>
            @endguest
        </div>
    </div>
</nav>
