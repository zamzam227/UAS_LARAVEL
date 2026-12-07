@php
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
@endphp
<div class="card inspector-card h-100">
  <div class="card-body">
    <div class="d-flex align-items-center gap-3 mb-2">
      <span class="inspector-avatar">{{ mb_strtoupper(mb_substr($inspector->nama, 0, 1)) }}</span>
      <div class="flex-grow-1">
        <div class="fw-semibold">{{ $inspector->nama }}</div>
        <div class="small text-secondary">📍 {{ $inspector->kota }}</div>
      </div>
      <span class="badge text-bg-success">{{ $inspector->status }}</span>
    </div>

    <p class="small text-secondary mb-2">{{ $inspector->bio }}</p>

    <div class="small mb-1">⭐ <b>{{ number_format($inspector->rating, 1) }}</b> · {{ $inspector->jumlah_inspeksi }} inspeksi · {{ $inspector->pengalaman_tahun }} thn pengalaman</div>
    <div class="small mb-1">🔧 {{ $inspector->spesialis }}</div>
    <div class="small fw-semibold mb-2">
      @if ($inspector->tarif_motor) 🏍 {{ $rp($inspector->tarif_motor) }} &nbsp; @endif
      @if ($inspector->tarif_mobil) 🚗 {{ $rp($inspector->tarif_mobil) }} @endif
      @if (! $inspector->tarif_motor && ! $inspector->tarif_mobil) Tarif hubungi inspektor @endif
    </div>
    <div class="small">📞 <a href="tel:{{ $inspector->kontak }}">{{ $inspector->kontak }}</a></div>
  </div>
</div>
