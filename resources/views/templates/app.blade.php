<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Beasiswa')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
 <a class="navbar-brand me-2" href="#">
      <img
        src="https://smkwikrama.sch.id/assets2/wikrama-logo.png"
        height="50px"
        alt="WIKRAMA Logo"
        loading="lazy"
        style="margin-top: -1px;"
      />
       <span class="fw-bold text-dark fs-6">SMK Wikrama Bogor</span>
    </a>
    <button
      data-mdb-collapse-init
      class="navbar-toggler"
      type="button"
      data-mdb-target="#navbarButtonsExample"
      aria-controls="navbarButtonsExample"
      aria-expanded="false"
      aria-label="Toggle navigation"
    >
      <i class="fas fa-bars"></i>
    </button>

     <div class="collapse navbar-collapse" id="navbarButtonsExample">
      <div class="ms-auto d-flex align-items-center">
        <a class="nav-link text-primary fw-semibold me-3" href="#informasi">Informasi</a>
          <a href="{{ route('login') }}" class="text-primary text-decoration-none px-3 me-2 fw-semibold">
            Login
          </a>
          <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">
            Sign up
          </a>
      </div>
    </div>
  </div>
</nav>

    @yield('hero')
    <div class="container mt-4">
        @yield('content')
    </div>

    <footer class="text-center mt-5 py-3 border-top">
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html