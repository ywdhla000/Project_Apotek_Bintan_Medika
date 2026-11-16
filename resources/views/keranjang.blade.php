@extends('layouts.app')
@section('title','Keranjang & Checkout')
@section('content')
@php $langsung = $langsung ?? false; @endphp
<h1 style="margin-bottom:1rem">{{ $langsung ? 'Beli Langsung' : 'Keranjang & Checkout' }}</h1>
@if($langsung)<p style="margin:-.5rem 0 1rem;color:var(--muted);font-size:.9rem">Hanya item ini yang dibeli. Isi keranjang Anda tidak berubah. <a class="link link--strong" href="{{ route('etalase') }}">Kembali ke etalase</a></p>@endif
<div class="cols">
<section class="bx"><h2>Item Keranjang</h2>
@forelse($lines as $l) @php $o=$l['obat']; @endphp
<div class="row">@if($o->gambar_url)<img src="{{ $o->gambar_url }}" alt="" width="52" height="52" style="flex:none;border-radius:12px;object-fit:contain;background:#fff;border:1px solid var(--line)">@endif<div class="row__main"><strong>{{ $o->nama }}</strong> @if($o->resep)<span class="tag">Resep</span>@endif<small>{{ \App\Support\Fmt::rp($o->harga) }} · stok {{ $o->stok }}</small></div>
 <div class="qty">
  <form method="POST" action="{{ route('keranjang.update',$o) }}" style="display:contents">@csrf @method('PATCH')<input type="hidden" name="aksi" value="m">@if($langsung)<input type="hidden" name="langsung" value="1">@endif<button type="submit">−</button></form>
  <span>{{ $l['qty'] }}</span>
  <form method="POST" action="{{ route('keranjang.update',$o) }}" style="display:contents">@csrf @method('PATCH')<input type="hidden" name="aksi" value="p">@if($langsung)<input type="hidden" name="langsung" value="1">@endif<button type="submit">+</button></form>
 </div>
 <strong style="min-width:90px;text-align:right">{{ \App\Support\Fmt::rp($o->harga*$l['qty']) }}</strong>
 <form method="POST" action="{{ route('keranjang.hapus',$o) }}" style="display:contents">@csrf @method('DELETE')@if($langsung)<input type="hidden" name="langsung" value="1">@endif<button class="btn btn-ghost btn-sm" type="submit">Hapus</button></form></div>
@empty
<p class="empty">Keranjang kosong. <a class="link link--strong" href="{{ route('etalase') }}">Belanja dulu</a></p>
@endforelse
</section>

<aside class="bx"><h2>Pembayaran</h2>
<form method="POST" action="{{ route('checkout') }}" enctype="multipart/form-data" id="fco">@csrf
@if($langsung)<input type="hidden" name="langsung" value="1">@endif
<div class="sum"><span>Subtotal</span><span>{{ \App\Support\Fmt::rp($total) }}</span></div><div class="sum sum--t"><span>Total</span><span id="tot">{{ \App\Support\Fmt::rp($total) }}</span></div>
<p style="margin:1rem 0;padding:.7rem .9rem;border-radius:14px;background:var(--mist);color:var(--blue);font-size:.85rem">Pesanan diambil langsung di apotek. Tunjukkan struk atau QR ke apoteker.</p>
@if($resepNames)
<label class="field"><span class="field__label">Upload resep dokter (JPG/PNG/PDF)</span><input type="file" name="resep" accept="image/*,.pdf" required>
<small style="color:var(--muted)">Keranjang berisi obat resep: <strong>{{ $resepNames }}</strong>. Resep diverifikasi apoteker.</small></label>
@endif
<label class="field"><span class="field__label">Metode pembayaran</span><select name="metode" id="metode"><option value="COD">Bayar di apotek (saat ambil obat)</option><option value="QR">QR (bayar sekarang, berlaku 1 jam)</option><option value="TF">Transfer bank (upload bukti)</option></select></label>
<button class="btn btn-primary btn-block" type="submit" @if(!count($lines)) disabled @endif>Checkout</button>
</form></aside>
</div>

@endsection
