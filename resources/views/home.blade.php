@extends('layouts.app')

@section('content')
    <!-- ===== BERANDA / HERO ===== -->
    <section id="beranda" class="hero p-4 p-md-5 mb-5">
      <div class="row align-items-center g-4">
        <div class="col-md-7 text-center text-md-start">
          <span class="badge badge-gold mb-3">💬 Chat Langsung dengan Penjual</span>
          <h1 class="display-5 fw-bold">Jual Beli Kendaraan Bekas, Tanpa Was-was.</h1>
          <p class="lead my-3">JB GARAGE mempertemukan penjual dan pembeli lewat katalog iklan, chat langsung untuk bertanya dan negosiasi, serta daftar inspektor yang siap memeriksa kendaraan sebelum Anda membeli.</p>
          <a href="#listing" class="btn btn-primary btn-lg me-2">Lihat Katalog</a>
          <a href="#kontak" class="btn btn-outline-light btn-lg">Hubungi Kami</a>
        </div>
        <div class="col-md-5 text-center">
          <img src="{{ asset('assets/logo-garasi-jb.jpg') }}" class="img-fluid hero-logo" alt="Logo Garasi JB" />
        </div>
      </div>
    </section>

    <!-- ===== TENTANG ===== -->
    <section id="tentang" class="mb-5">
      <h2 class="section-title">Tentang</h2>
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body p-4">
              <h2 class="h3">Profil Mahasiswa Semester 3</h2>
              <p class="text-secondary">Aplikasi ini dibuat sebagai proyek UAS menggunakan framework Laravel.</p>
              <table class="table table-sm mb-0">
                <tbody>
                  <tr><th scope="row" style="width:35%">Nama</th><td>Zamzam Firdaus</td></tr>
                  <tr><th scope="row">NIM</th><td>2500853</td></tr>
                  <tr><th scope="row">Program Studi</th><td>Pendidikan Sistem dan Teknologi Informasi</td></tr>
                  <tr><th scope="row">Semester</th><td>3</td></tr>
                  <tr><th scope="row">Tema Web</th><td>E-commerce — JB GARAGE</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card h-100">
            <div class="card-body p-4">
              <h3 class="h5">Apa itu JB GARAGE?</h3>
              <p class="text-secondary">Marketplace motor dan mobil bekas yang mempertemukan <b>Penjual</b> dan <b>Pembeli</b>. Pembeli menelusuri katalog iklan dan daftar inspektor, lalu chat langsung dengan penjual untuk bertanya atau negosiasi harga.</p>
              <div class="accordion" id="faq">
                <div class="accordion-item">
                  <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">Bagaimana cara menghubungi penjual?</button></h2>
                  <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faq"><div class="accordion-body small">Masuk ke akun pembeli, klik iklan yang diminati, lalu tekan Kirim Pesan. Anda bisa menanyakan detail kendaraan dan mengajukan tawaran harga. Percakapan berlanjut di menu Chat.</div></div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">Apa fungsi inspector?</button></h2>
                  <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faq"><div class="accordion-body small">Inspektor memeriksa kondisi unit secara langsung. Pembeli dapat memilih inspektor yang tersedia pada daftar Inspektor lalu menghubunginya sendiri.</div></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== KEUNGGULAN ===== -->
    <section id="fitur" class="mb-5">
      <h2 class="section-title">Keunggulan Kami</h2>
      <div class="row g-3">
        <div class="col-md-4">
          <div class="card feature-card h-100"><div class="card-body">
            <div class="feature-icon mb-2">💬</div>
            <h5 class="card-title">Chat &amp; Negosiasi</h5>
            <p class="card-text text-secondary">Tanya detail kendaraan dan ajukan tawaran harga langsung kepada penjual lewat chat.</p>
            <a href="#listing" class="btn btn-primary btn-sm">Lihat Katalog</a>
          </div></div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100"><div class="card-body">
            <div class="feature-icon mb-2">🔍</div>
            <h5 class="card-title">Inspeksi Terverifikasi</h5>
            <p class="card-text text-secondary">Inspektor berpengalaman memeriksa kondisi mesin, rangka, dan dokumen kendaraan.</p>
            <a href="#inspektor" class="btn btn-primary btn-sm">Lihat Inspektor</a>
          </div></div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card h-100"><div class="card-body">
            <div class="feature-icon mb-2">📷</div>
            <h5 class="card-title">Hingga 20 Foto</h5>
            <p class="card-text text-secondary">Penjual dapat mengunggah sampai 20 foto per iklan agar kondisi kendaraan terlihat jelas.</p>
            <a href="#listing" class="btn btn-primary btn-sm">Lihat Katalog</a>
          </div></div>
        </div>
      </div>
    </section>

    <!-- ===== LISTING: pencarian, filter, pagination (data dari /api/listings) ===== -->
    <section id="listing" class="mb-5">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <h2 class="section-title mb-0">Katalog Iklan Kendaraan</h2>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-12 col-md-6"><input type="search" id="cari" class="form-control" placeholder="Cari kendaraan atau kota…" aria-label="Cari" /></div>
        <div class="col-6 col-md-3"><select id="filterJenis" class="form-select" aria-label="Jenis"><option value="">Semua jenis</option><option value="motor">Motor</option><option value="mobil">Mobil</option></select></div>
        <div class="col-6 col-md-3"><select id="urut" class="form-select" aria-label="Urutkan"><option value="baru">Terbaru</option><option value="murah">Harga termurah</option><option value="mahal">Harga termahal</option></select></div>
      </div>
      <div class="row g-3" id="gridListing"></div>
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 mt-4">
        <small class="text-secondary" id="infoListing"></small>
        <nav aria-label="Navigasi halaman listing" id="pagerListing"></nav>
      </div>
    </section>

    <!-- ===== INSPEKTOR: hanya yang berstatus Tersedia ===== -->
    <section id="inspektor" class="mb-5">
      <h2 class="section-title">Inspektor Tersedia</h2>
      <p class="text-secondary">Ingin unit diperiksa dulu sebelum membeli? Pilih inspektor di bawah ini dan hubungi langsung.</p>
      <div class="row g-3" id="gridInspektor">
        @forelse ($inspectors as $inspector)
          <div class="col-12 col-md-6 col-lg-4">@include('partials.inspector-card', ['inspector' => $inspector])</div>
        @empty
          <div class="col-12"><div class="alert alert-secondary mb-0">Belum ada inspektor yang tersedia.</div></div>
        @endforelse
      </div>
    </section>

    <!-- ===== KONTAK ===== -->
    <section id="kontak" class="mb-4">
      <h2 class="section-title">Kontak</h2>
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="card h-100"><div class="card-body p-4">
            <h3 class="h5">Hubungi JB GARAGE</h3>
            <p class="text-secondary">Ada pertanyaan soal iklan, chat, atau ingin menjadi inspektor? Kirim pesan dan tim kami akan membalas.</p>
            <p class="mb-1">📍 Purwakarta, Jawa Barat</p>
            <p class="mb-1">✉️ garasijbmotor@gmail.com</p>
            <p class="mb-0">🕘 Senin–Sabtu, 09.00–17.00 WIB</p>
          </div></div>
        </div>
        <div class="col-lg-7">
          <div class="card"><div class="card-body p-4">
            <div id="alertTerkirim" class="alert alert-success d-none" role="alert">✅ Pesan Anda berhasil dikirim. Terima kasih!</div>
            <form id="formKontak" novalidate>
              <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" placeholder="Masukkan nama" required />
                <div class="invalid-feedback">Nama wajib diisi.</div>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="nama@email.com" required />
                <div class="invalid-feedback">Masukkan email yang valid.</div>
              </div>
              <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea class="form-control" id="pesan" rows="4" placeholder="Tulis pesan Anda" required></textarea>
                <div class="invalid-feedback">Pesan wajib diisi.</div>
              </div>
              <button type="button" id="btnKirim" class="btn btn-primary">Kirim Pesan</button>
            </form>
          </div></div>
        </div>
      </div>
    </section>
@endsection

@section('modals')
  <!-- Modal konfirmasi kirim pesan -->
  <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="judulModal">Konfirmasi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">Apakah Anda yakin ingin mengirim pesan ini?</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="button" class="btn btn-primary" id="btnYa">Ya, Kirim</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal detail listing -->
  <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="detailJudul" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="detailJudul"></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
        <div class="modal-body" id="detailBody"></div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
