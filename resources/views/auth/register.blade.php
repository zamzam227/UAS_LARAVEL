@extends('layouts.app')

@section('title', 'Daftar — JB GARAGE')

@section('content')
<div class="card auth-card shadow-sm"><div class="card-body p-4">
  <div class="text-center mb-3">
    <img src="{{ asset('assets/logo-garasi-jb.jpg') }}" class="auth-logo mb-2" alt="Logo" />
    <h1 class="h4">Buat Akun JB GARAGE</h1>
  </div>

  @if ($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif

  <form id="formReg" method="POST" action="{{ route('register') }}" novalidate>
    @csrf
    <div class="mb-3">
      <label for="nama" class="form-label">Nama Lengkap</label>
      <input type="text" class="form-control" id="nama" name="name" value="{{ old('name') }}" minlength="3" maxlength="60" required />
      <div class="invalid-feedback">Nama minimal 3 karakter.</div>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required />
      <div class="invalid-feedback">Masukkan email yang valid.</div>
    </div>
    <div class="mb-3">
      <label class="form-label d-block">Daftar sebagai</label>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role" id="rPembeli" value="pembeli" {{ old('role', 'pembeli') === 'pembeli' ? 'checked' : '' }} />
        <label class="form-check-label" for="rPembeli">Pembeli</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role" id="rPenjual" value="penjual" {{ old('role') === 'penjual' ? 'checked' : '' }} />
        <label class="form-check-label" for="rPenjual">Penjual</label>
      </div>
    </div>
    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" autocomplete="new-password" required />
      <div class="progress mt-2" style="height:6px"><div class="progress-bar" id="pwBar" style="width:0"></div></div>
      <div class="form-text" id="pwHint">Minimal 8 karakter, kombinasi huruf dan angka.</div>
      <div class="invalid-feedback" id="pwErr">Password minimal 8 karakter dan mengandung huruf serta angka.</div>
    </div>
    <div class="mb-3">
      <label for="password2" class="form-label">Konfirmasi Password</label>
      <input type="password" class="form-control" id="password2" name="password_confirmation" autocomplete="new-password" required />
      <div class="invalid-feedback">Konfirmasi password tidak sama.</div>
    </div>
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" id="setuju" name="setuju" value="1" required />
      <label class="form-check-label" for="setuju">Saya setuju dengan syarat &amp; ketentuan JB GARAGE</label>
      <div class="invalid-feedback">Anda harus menyetujui syarat &amp; ketentuan.</div>
    </div>
    <button type="submit" class="btn btn-primary w-100" id="btnReg">Daftar</button>
  </form>

  <p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div></div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/register.js') }}"></script>
@endpush
