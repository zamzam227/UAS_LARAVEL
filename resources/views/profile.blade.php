@extends('layouts.app')

@section('title', 'Profil Pengguna — JB GARAGE')

@section('content')

    <div class="profile-page">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Profil Saya</h1>
                <p class="text-secondary mb-0">
                    Kelola informasi pribadi akun JB Garage Anda.
                </p>
            </div>

            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                Kembali
            </a>
        </div>

        <div class="row g-4">

            <!-- KOLOM PROFIL -->
            <div class="col-lg-4">

                <div class="card profile-card h-100">
                    <div class="card-body text-center p-4">

                        <div class="profile-avatar-wrapper">

                            @if($user->avatar_path)
                                <img src="{{ asset('storage/' . $user->avatar_path) }}" class="profile-avatar"
                                    alt="Foto Profil">
                            @else
                                <div class="profile-avatar-placeholder">
                                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                        </div>

                        <h4 class="fw-bold mt-3 mb-1">
                            {{ $user->name }}
                        </h4>

                        <p class="text-secondary mb-2">
                            {{ $user->email }}
                        </p>

                        <span class="badge rounded-pill text-bg-warning">
                            {{ ucfirst($user->role) }}
                        </span>

                        <hr class="my-4">

                        <div class="text-start">

                            <div class="profile-info-item">
                                <span>Nomor Telepon</span>
                                <strong>
                                    {{ $user->phone ?: 'Belum diisi' }}
                                </strong>
                            </div>

                            <div class="profile-info-item">
                                <span>Kota Domisili</span>
                                <strong>
                                    {{ $user->city ?: 'Belum diisi' }}
                                </strong>
                            </div>

                            <div class="profile-info-item">
                                <span>Bergabung Sejak</span>
                                <strong>
                                    {{ $user->created_at->format('d M Y') }}
                                </strong>
                            </div>

                        </div>

                        <hr>

                        <div class="text-start">
                            <h6 class="fw-bold">Tentang Saya</h6>

                            <p class="text-secondary small mb-0">
                                {{ $user->bio ?: 'Pengguna belum menambahkan deskripsi profil.' }}
                            </p>
                        </div>

                    </div>
                </div>

            </div>

            <!-- KOLOM EDIT PROFIL -->
            <div class="col-lg-8">

                <div class="card profile-card">

                    <div class="card-header bg-white p-4">
                        <h5 class="fw-bold mb-1">
                            Informasi Pribadi
                        </h5>

                        <p class="text-secondary small mb-0">
                            Perbarui informasi akun Anda.
                        </p>
                    </div>

                    <div class="card-body p-4">

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">

                            @csrf
                            @method('PATCH')

                            <!-- FOTO PROFIL -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Foto Profil
                                </label>

                                <input type="file" name="avatar" class="form-control"
                                    accept="image/jpeg,image/png,image/webp">

                                <small class="text-secondary">
                                    Format JPG, PNG, WEBP. Maksimal 5 MB.
                                </small>

                                @error('avatar')
                                    <div class="text-danger small">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- NAMA -->
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Nama Lengkap
                                </label>

                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                                    required>

                                @error('name')
                                    <div class="text-danger small">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- EMAIL -->
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Email
                                </label>

                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>

                                <small class="text-secondary">
                                    Email akun tidak dapat diubah melalui halaman ini.
                                </small>

                            </div>

                            <div class="row">

                                <!-- TELEPON -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Nomor Telepon
                                    </label>

                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">

                                    @error('phone')
                                        <div class="text-danger small">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <!-- KOTA -->
                                <div class="col-md-6 mb-3">

                                    <label class="form-label fw-semibold">
                                        Kota Domisili
                                    </label>

                                    <input type="text" name="city" class="form-control"
                                        value="{{ old('city', $user->city) }}" placeholder="Contoh: Bandung">

                                    @error('city')
                                        <div class="text-danger small">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <!-- BIO -->
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Deskripsi / Bio
                                </label>

                                <textarea name="bio" class="form-control" rows="5" maxlength="1000"
                                    placeholder="Ceritakan sedikit tentang diri Anda...">{{ old('bio', $user->bio) }}</textarea>

                                @error('bio')
                                    <div class="text-danger small">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="d-flex justify-content-end">

                                <button type="submit" class="btn btn-primary px-4">
                                    Simpan Perubahan
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

            </div>

        </div>

    </div>

@endsection