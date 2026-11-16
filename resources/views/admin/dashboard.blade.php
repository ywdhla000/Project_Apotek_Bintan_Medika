@extends('layouts.admin')
@section('title','Ringkasan')
@section('subtitle', now()->translatedFormat('l, j M Y'))
@section('content')
<div class="dash__banner"><div class="dash__banner-content"><h2>Selamat Datang di Farmasi Bintan Medika</h2>
<p>Pantau ketersediaan stok obat di rak etalase, kelola supplier, dan verifikasi pesanan masuk secara langsung.</p></div>
<div class="dash__banner-media"><img src="{{ asset('assets/img/rak.jpg') }}" alt="Rak Obat Apotek"></div></div>

@if(count($alerts))<div class="alertbox"><strong>{{ count($alerts) }} peringatan stok &amp; kadaluarsa:</strong> {{ implode(' · ',$alerts) }}</div>@endif
@if($pendingProof)<div class="alertbox"><strong>{{ $pendingProof }} bukti transfer menunggu konfirmasi.</strong> <a class="link link--strong" href="{{ route('admin.konfirmasi') }}">Periksa sekarang</a></div>@endif

<section class="statgrid">
@foreach([['Total jenis obat',$totalObat,'Terdaftar di etalase',78,0],['Stok menipis',$low,$exp.' hampir kadaluarsa',32,1],['Pesanan hari ini',$todayCount,$wait.' menunggu verifikasi',60,0],['Pendapatan hari ini',\App\Support\Fmt::rp($income),'Dari '.$todayCount.' pesanan',85,0]] as [$l,$v,$n,$w,$warn])
<div class="stat {{ $warn?'stat--warn':'' }}" style="--w:{{ $w }}%"><div class="stat__label">{{ $l }}</div><div class="stat__value">{{ $v }}</div><div class="stat__note">{{ $n }}</div></div>
@endforeach
</section>

<section class="panel"><div class="panel__head"><h2 class="panel__title">Pesanan Terbaru</h2><a href="{{ route('admin.pesanan') }}" class="panel__link">Lihat semua →</a></div>
<table class="ordertable"><thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Total</th><th>Status</th></tr></thead><tbody>
@foreach($orders as $o)<tr><td>{{ $o->no }}</td><td>{{ $o->user->name }}</td><td>{{ \App\Support\Fmt::rp($o->total) }}</td><td>{!! \App\Support\Fmt::pill($o->status) !!}</td></tr>@endforeach
</tbody></table></section>
@endsection
