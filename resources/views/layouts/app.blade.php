<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Data Mahasiswa UHN IGB Sugriwa')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--navy:#0b2b4a;--accent:#12355b}
    .bg-navy{background:var(--navy);color:#fff}
    .card-elegant{border:0;border-radius:8px;box-shadow:0 6px 18px rgba(11,43,74,0.06)}
    .logo-img{height:44px;}
  </style>
</head>
<body class="bg-light">
  <nav class="navbar navbar-expand-lg bg-navy navbar-dark">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="{{ asset('logo.png') }}" alt="logo" class="logo-img me-2">
        <div>
          <div class="fw-bold">Data Mahasiswa UHN IGB Sugriwa</div>
          <small class="text-white-50">Sistem Data Mahasiswa</small>
        </div>
      </a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link text-white" href="{{ url('/') }}">Beranda</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container my-4">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="text-center py-3 mt-5 bg-white border-top">
    <small>&copy; 2025 Universitas Hindu Negeri I Gusti Bagus Sugriwa</small>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
setTimeout(() => {
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(a => { if (a.classList.contains('show')) a.classList.remove('show'); });
}, 4000);
</script>
</body>
</html>
