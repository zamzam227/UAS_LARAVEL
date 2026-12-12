<nav class="navbar navbar-expand-lg navbar-dark navbar-jb sticky-top">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
      <img src="{{ asset('assets/logo-garasi-jb.jpg') }}" alt="Logo Garasi JB" />
      <span>JB GARAGE</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
      aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuUtama">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#listing">Listing</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#inspektor">Inspektor</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
      </ul>

      <ul class="navbar-nav ms-lg-3 align-items-lg-center gap-lg-2" id="authNav">
        @guest
          <li class="nav-item"><a class="btn btn-outline-light btn-sm w-100" href="{{ route('login') }}">Masuk</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm w-100 text-danger fw-semibold" href="{{ route('register') }}">Daftar</a></li>
        @endguest

        @auth
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
              <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
              <span>{{ explode(' ', auth()->user()->name)[0] }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <h6 class="dropdown-header">
                  {{ auth()->user()->email }}<br>
                  <span class="badge text-bg-{{ auth()->user()->role === 'pembeli' ? 'info' : 'warning' }}">{{ auth()->user()->role }}</span>
                </h6>
              </li>
               <!-- MENU PROFIL -->
              <li>
        <a class="dropdown-item" href="{{ route('profile.show') }}">
            👤 Profil Saya
          </a>
      </li>
              @if (auth()->user()->isSeller())
                <li><a class="dropdown-item" href="{{ route('dashboard') }}">📊 Dashboard Penjual</a></li>
                <li><a class="dropdown-item" href="{{ route('sell') }}">➕ Pasang Iklan</a></li>
              @endif
              <li>
                <a class="dropdown-item d-flex justify-content-between align-items-center gap-3" href="{{ route('chat') }}">
                  💬 Chat <span class="badge text-bg-danger d-none" id="chatBadge"></span>
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button class="dropdown-item text-danger" type="submit">🚪 Keluar</button>
                </form>
              </li>
            </ul>
          </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
