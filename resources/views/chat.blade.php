@extends('layouts.app')

@section('title', 'Chat — JB GARAGE')

@section('content')
    <h1 class="h3 section-title">Chat &amp; Negosiasi</h1>
    <div class="row g-3 chat-wrap">
      <div class="col-lg-4">
        <div class="card h-100"><div class="card-header bg-white fw-bold">Percakapan</div>
          <div class="list-group list-group-flush chat-list" id="convList"></div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card h-100" id="threadCard">
          <div class="card-body d-flex align-items-center justify-content-center text-secondary" id="emptyThread" style="min-height:400px">Pilih percakapan di sebelah kiri.</div>
          <div class="d-none" id="thread">
            <div class="card-header bg-white d-flex align-items-center gap-3" id="threadHead"></div>
            <div class="chat-messages" id="msgs"></div>
            <div class="card-footer bg-white">
              <div id="sendErr" class="text-danger small mb-1"></div>
              <form id="formSend" class="row g-2" novalidate>
                <div class="col-12"><textarea id="msgInput" class="form-control" rows="2" maxlength="1000" placeholder="Tulis pesan…" required></textarea></div>
                <div class="col-7 col-md-6"><div class="input-group input-group-sm"><span class="input-group-text">Tawaran Rp</span><input type="number" id="offerInput" class="form-control" min="100000" step="50000" placeholder="opsional" /></div></div>
                <div class="col-5 col-md-6 text-end"><button type="submit" class="btn btn-primary btn-sm" id="btnSend">Kirim</button></div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/chat.js') }}"></script>
@endpush
