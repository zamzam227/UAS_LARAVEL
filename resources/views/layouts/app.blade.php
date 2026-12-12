<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="app-url" content="{{ url('/') }}" />
  <title>@yield('title', 'JB GARAGE — Marketplace Kendaraan Bekas Aman')</title>
      <!-- Favicon JB Garage -->
    <link rel="icon" type="image/png"
          href="{{ asset('assets/logo-garasi-jb.jpg')}}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet" />
  <link href="{{ asset('assets/style.css') }}" rel="stylesheet" />
</head>
<body>

  @include('partials.navbar')

  <main class="container py-4">
    @if (session('status'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif
    @if (session('error'))
      <div class="alert alert-warning alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif

    @yield('content')
  </main>

  @yield('modals')

  <footer class="py-4 mt-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small">
      <span>© {{ now()->year }} JB GARAGE · Proyek UAS — Laravel</span>
      <span>Dibuat oleh Zamzam Firdaus · 2500853</span>
    </div>
  </footer>

  <script>window.JB_USER = @json(auth()->user()?->toClient());</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('assets/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
