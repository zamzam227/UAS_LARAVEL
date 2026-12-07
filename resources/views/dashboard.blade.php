@extends('layouts.app')

@section('title', 'Dashboard Penjual — JB GARAGE')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
      <h1 class="h3 section-title mb-0">Dashboard Penjual</h1>
      <a href="{{ route('sell') }}" class="btn btn-primary btn-sm">➕ Pasang Iklan</a>
    </div>

    <div id="area">
      <div class="row g-3 mb-4">
        <div class="col-6 col-lg"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon ic-red mb-2">📋</div><div class="small text-secondary">Iklan Aktif</div><div class="stat-value" id="stAktif">0</div></div></div></div>
        <div class="col-6 col-lg"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon ic-green mb-2">✅</div><div class="small text-secondary">Unit Terjual</div><div class="stat-value" id="stSold">0</div></div></div></div>
        <div class="col-6 col-lg"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon ic-cyan mb-2">👁</div><div class="small text-secondary">Total Views</div><div class="stat-value" id="stViews">0</div></div></div></div>
        <div class="col-6 col-lg"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon ic-gold mb-2">👥</div><div class="small text-secondary">Pembeli Chat</div><div class="stat-value" id="stChat">0</div></div></div></div>
        <div class="col-6 col-lg"><div class="card stat-card h-100"><div class="card-body"><div class="stat-icon ic-green mb-2">💬</div><div class="small text-secondary">Pesan Belum Dibaca</div><div class="stat-value" id="stUnread">0</div></div></div></div>
      </div>

      <ul class="nav nav-pills bg-white border rounded-3 p-1 mb-4 d-inline-flex flex-wrap" role="tablist">
        <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#t-katalog" type="button" role="tab">Katalog Saya</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t-terjual" type="button" role="tab">Terjual &amp; Stok</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t-inspektor" type="button" role="tab">Inspektor</button></li>
        <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t-chat" type="button" role="tab">Chat &amp; Negosiasi <span class="badge text-bg-danger d-none" id="tabBadge"></span></button></li>
      </ul>

      <div class="tab-content">
        <div class="tab-pane fade show active" id="t-katalog" role="tabpanel"><div class="row g-3" id="gridKatalog"></div></div>
        <div class="tab-pane fade" id="t-terjual" role="tabpanel">
          <div class="row g-3 mb-3">
            @foreach (['motor' => ['🏍', 'Motor'], 'mobil' => ['🚗', 'Mobil']] as $jenis => [$ikon, $label])
              <div class="col-12 col-md-6">
                <div class="card h-100"><div class="card-body">
                  <div class="fw-bold mb-3">{{ $ikon }} Stok {{ $label }}</div>
                  <div class="row text-center g-2">
                    <div class="col-4"><div class="stat-value" data-stock="{{ $jenis }}.tersedia">0</div><div class="small text-secondary">Tersedia</div></div>
                    <div class="col-4"><div class="stat-value" data-stock="{{ $jenis }}.review">0</div><div class="small text-secondary">Direview</div></div>
                    <div class="col-4"><div class="stat-value text-success" data-stock="{{ $jenis }}.terjual">0</div><div class="small text-secondary">Terjual</div></div>
                  </div>
                </div></div>
              </div>
            @endforeach
          </div>

          <div class="row g-3 mb-3">
            <div class="col-12 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Total nilai penjualan</div><div class="stat-value" id="sumNilai">Rp 0</div></div></div></div>
            <div class="col-6 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Terjual bulan ini</div><div class="stat-value" id="sumBulanIni">0</div></div></div></div>
            <div class="col-6 col-md-4"><div class="card h-100"><div class="card-body"><div class="small text-secondary">Stok masih tersedia</div><div class="stat-value" id="sumTersedia">0</div></div></div></div>
          </div>

          <div class="card">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
              <span class="fw-bold">Riwayat Unit Terjual</span>
              <select id="filterTerjual" class="form-select form-select-sm w-auto" aria-label="Filter jenis">
                <option value="">Semua jenis</option><option value="motor">Motor</option><option value="mobil">Mobil</option>
              </select>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead><tr><th>Unit</th><th>Jenis</th><th>Kota</th><th class="text-end">Harga</th><th>Terjual pada</th><th></th></tr></thead>
                <tbody id="tbTerjual"></tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="tab-pane fade" id="t-inspektor" role="tabpanel">
          <div class="row g-3">
            @forelse ($inspectors as $inspector)
              <div class="col-12 col-md-6 col-lg-4">@include('partials.inspector-card', ['inspector' => $inspector])</div>
            @empty
              <div class="col-12"><div class="alert alert-secondary mb-0">Belum ada inspektor yang tersedia.</div></div>
            @endforelse
          </div>
        </div>
        <div class="tab-pane fade" id="t-chat" role="tabpanel"><div id="listChat"></div></div>
      </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/dashboard.js') }}"></script>
@endpush
