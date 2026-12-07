@extends('layouts.app')

@section('title', 'Pasang Iklan — JB GARAGE')

@section('content')
    <h1 class="h3 section-title">Pasang Iklan Kendaraan</h1>
    <div class="row g-4" id="areaJual">
      <div class="col-lg-7">
        <div class="card"><div class="card-body p-4">
          <div id="alertOk" class="alert alert-success d-none">✅ Iklan berhasil dipublikasikan!</div>
          <div id="alertErr" class="alert alert-danger d-none"></div>
          <form id="formIklan" novalidate>
            <div class="mb-3"><label for="judul" class="form-label">Judul / Nama Kendaraan</label>
              <input type="text" class="form-control" id="judul" maxlength="60" placeholder="contoh: Honda Vario 150" required />
              <div class="invalid-feedback">Judul wajib diisi (maks. 60 karakter).</div></div>
            <div class="row g-3 mb-3">
              <div class="col-6"><label for="jenis" class="form-label">Jenis</label>
                <select class="form-select" id="jenis" required><option value="motor">Motor</option><option value="mobil">Mobil</option></select></div>
              <div class="col-6"><label for="tahun" class="form-label">Tahun</label>
                <input type="number" class="form-control" id="tahun" min="1990" max="{{ now()->year + 1 }}" required />
                <div class="invalid-feedback">Tahun 1990–{{ now()->year + 1 }}.</div></div>
              <div class="col-6"><label for="harga" class="form-label">Harga (Rp)</label>
                <input type="number" class="form-control" id="harga" min="500000" step="50000" required />
                <div class="invalid-feedback">Minimal Rp 500.000.</div></div>
              <div class="col-6"><label for="kota" class="form-label">Kota</label>
                <input type="text" class="form-control" id="kota" maxlength="40" required />
                <div class="invalid-feedback">Kota wajib diisi.</div></div>
            </div>
            <div class="mb-3"><label for="deskripsi" class="form-label">Deskripsi</label>
              <textarea class="form-control" id="deskripsi" rows="3" maxlength="500" required></textarea>
              <div class="invalid-feedback">Deskripsi wajib diisi.</div></div>

            <label class="form-label">Foto Kendaraan <span class="text-secondary small">(1–20 foto, JPG/PNG/WEBP, maks. 5 MB per foto)</span></label>
            <div class="dropzone mb-2" id="dropzone" tabindex="0">
              <div class="fs-2">📷</div>
              <div><b>Klik</b> atau seret foto ke sini</div>
              <input type="file" id="fileInput" accept="image/jpeg,image/png,image/webp" multiple hidden />
            </div>
            <div id="fotoCount" class="small text-secondary mb-1">0 / 20 foto</div>
            <div id="fotoErr" class="text-danger small mb-2"></div>
            <div class="row g-2 mb-4" id="previews"></div>

            <button type="submit" class="btn btn-primary" id="btnPublish">Publikasikan Iklan</button>
          </form>
        </div></div>
      </div>
      <div class="col-lg-5" id="iklan-saya">
        <div class="card"><div class="card-header bg-white fw-bold">Iklan Saya</div>
          <div class="list-group list-group-flush" id="myList"></div>
          <div class="card-footer bg-white" id="myPager"></div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/sell.js') }}"></script>
@endpush
