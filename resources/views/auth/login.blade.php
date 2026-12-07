@extends('layouts.app')

@section('title', 'Masuk — JB GARAGE')

@section('content')
<div class="card auth-card shadow-sm"><div class="card-body p-4">
  <div class="text-center mb-3">
    <img src="{{ asset('assets/logo-garasi-jb.jpg') }}" class="auth-logo mb-2" alt="Logo" />
    <h1 class="h4">Masuk ke JB GARAGE</h1>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
  @endif

  <form id="formLogin" method="POST" action="{{ route('login') }}" novalidate>
    @csrf
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus />
      <div class="invalid-feedback">Masukkan email yang valid.</div>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <div class="input-group has-validation">
        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required />
        <button class="btn btn-outline-secondary" type="button" id="togglePw">Lihat</button>
        <div class="invalid-feedback">Password wajib diisi.</div>
      </div>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" />
      <label class="form-check-label" for="remember">Ingat saya</label>
    </div>
    <button type="submit" class="btn btn-primary w-100" id="btnLogin">Masuk</button>
  </form>

  <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
  <div class="alert alert-secondary small mt-3 mb-0">
    <b>Akun demo</b> (password: <code>Demo1234</code>)<br>
    Penjual: penjual@jbgarage.test<br>
    Pembeli: pembeli@jbgarage.test<br>
    Pembeli 2: pembeli2@jbgarage.test
  </div>
</div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/login.js') }}"></script>
@endpush
