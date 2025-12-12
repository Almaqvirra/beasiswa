<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Aplikasi Beasiswa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item dropdown ms-3">
                                <a class="nav-link dropdown-toggle" href="#" id="dataMasterDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-database me-2"></i>Data Master
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="dataMasterDropdown">
                                    <li><a class="dropdown-item" href="{{ route('admin.beasiswa.index') }}">
                                        <i></i>Data Beasiswa
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.pendaftaran.index') }}">
                                        <i></i>Data Pendaftaran
                                    </a></li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            {{-- <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('beasiswa.index') ? 'active' : '' }}" href="{{ route('beasiswa.index') }}">
                                    <i class="fas fa-list me-2"></i>Daftar Beasiswa
                                </a>
                            </li> --}}
                            {{-- <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pendaftaran.create') ? 'active' : '' }}" href="{{ route('pendaftaran.create') }}">
                                    <i class="fas fa-plus me-2"></i>Daftar Beasiswa
                                </a>
                            </li> --}}
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('pendaftaran.index') }}">
                                    <i class="fas fa-file-alt me-2"></i>Riwayat Pendaftaran
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                <ul class="navbar-nav">
                    @auth
                       <ul class="navbar-nav ms-auto pe-3">
                            <li class="nav-item">
                                <a href="{{ route('logout') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </a>
                            </li>
                        </ul>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid mt-4">
        <h2 class="mb-4">@yield('page-title', 'Dashboard')</h2>
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
