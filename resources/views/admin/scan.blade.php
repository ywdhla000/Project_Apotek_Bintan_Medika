@extends('layouts.admin')
@section('title','Scan QR Pesanan')
@section('subtitle','Arahkan kamera ke QR di struk pembeli saat mengambil obat.')
@push('css')<link rel="stylesheet" href="{{ asset('assets/css/pembayaran.css') }}">@endpush
@section('content')
<div id="scanApp" data-cari="{{ route('admin.scan.cari') }}" data-jsqr="{{ asset('assets/js/jsQR.js') }}" data-csrf="{{ csrf_token() }}" data-pesanan="{{ route('admin.pesanan') }}" data-konfirmasi="{{ route('admin.konfirmasi') }}" hidden></div>
<div class="sgrid">
<section class="panel">
 <div class="panel__head"><h2 class="panel__title">Kamera</h2><span class="pill pill--idle" id="cs">Kamera mati</span></div>
 <div class="vf" id="vf">
  <video id="vid" playsinline muted></video>
  <div class="vf__frame"><i></i><i></i><i></i><i></i><span class="vf__line"></span></div>
  <div class="vf__idle"><svg viewBox="0 0 24 24" fill="none"><path d="M4 8V6a2 2 0 0 1 2-2h2M16 4h2a2 2 0 0 1 2 2v2M20 16v2a2 2 0 0 1-2 2h-2M8 20H6a2 2 0 0 1-2-2v-2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><rect x="8" y="8" width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.6"/></svg><span>Tekan “Nyalakan kamera” untuk mulai memindai.</span></div>
 </div>
 <div class="ctrl"><button class="btn btn-primary" id="go" type="button">Nyalakan kamera</button><button class="btn btn-ghost" id="stop" type="button" hidden>Matikan kamera</button><button class="btn btn-ghost" id="flip" type="button" hidden>Ganti kamera</button></div>
 <p class="msg" id="msg" role="status" aria-live="polite">Kamera butuh izin browser dan koneksi aman (HTTPS atau localhost).</p>
 <div class="or">atau</div>
 <label class="field"><span class="field__label">Ketik nomor pesanan atau kode struk</span>
  <div class="mrow"><input id="manual" list="dl" placeholder="BM-0001" autocomplete="off"><button class="btn btn-ghost" id="cari" type="button">Cari</button></div></label>
 <datalist id="dl">@foreach($aktif as $o)<option value="{{ $o->no }}">{{ $o->user->name }}</option>@endforeach</datalist>
 <label class="btn btn-ghost btn-block" style="cursor:pointer;margin-top:.4rem">Pindai dari foto QR<input type="file" id="img" accept="image/*" hidden></label>
</section>
<section class="panel" id="res" aria-live="polite"><p class="placeholder">Hasil pemindaian akan tampil di sini.</p></section>
</div>
<section class="panel" style="margin-top:1.2rem"><h2 class="panel__title">Pemindaian terakhir</h2><ul class="hist" id="hist"><li><small>Belum ada pemindaian pada sesi ini.</small></li></ul></section>
<canvas id="cv" hidden></canvas>
@endsection
@push('js')<script src="{{ asset('assets/js/scan.js') }}"></script>@endpush
