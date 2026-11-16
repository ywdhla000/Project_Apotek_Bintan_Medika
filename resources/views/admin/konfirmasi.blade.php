@extends('layouts.admin')
@section('title','Konfirmasi Pembayaran')
@section('subtitle','Periksa bukti transfer pembeli sebelum pesanan diproses.')
@push('css')<link rel="stylesheet" href="{{ asset('assets/css/pembayaran.css') }}">@endpush
@php
 $ST=['wait'=>['Menunggu','pill--wait'],'ok'=>['Dikonfirmasi','pill--ok'],'bad'=>['Ditolak','pill--bad'],'none'=>['Belum upload','pill--none']];
 $TABS=['wait'=>'Menunggu konfirmasi','ok'=>'Dikonfirmasi','bad'=>'Ditolak','none'=>'Belum upload'];
 $EMPTY=['wait'=>'Tidak ada bukti transfer yang menunggu konfirmasi.','ok'=>'Belum ada pembayaran yang dikonfirmasi.','bad'=>'Tidak ada bukti yang ditolak.','none'=>'Semua pesanan transfer sudah punya bukti.'];
@endphp
@section('content')
<section class="panel">
<div class="tabs" role="tablist">@foreach($TABS as $k=>$l)<button type="button" role="tab" aria-selected="{{ $k===$tab?'true':'false' }}" class="{{ $k===$tab?'is-active':'' }}" onclick="location.href='{{ route('admin.konfirmasi',['tab'=>$k]) }}'">{{ $l }}<b>{{ $counts[$k] }}</b></button>@endforeach</div>
<div style="overflow-x:auto"><table class="ordertable"><thead><tr><th>No.</th><th>Pembeli</th><th>Total</th><th>Diunggah</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($rows as $x) @php $b=$x->proof; $s=$b->state ?? 'none'; @endphp
<tr><td>{{ $x->no }}</td><td>{{ $x->user->name }}</td><td>{{ \App\Support\Fmt::rp($x->total_bayar) }}</td><td>{{ $b ? \App\Support\Fmt::waktu($b->updated_at) : '-' }}</td>
<td><span class="pill {{ $ST[$s][1] }}">{{ $ST[$s][0] }}</span></td>
<td class="acts">@if($s==='none')<small>Menunggu pembeli</small>
@else<button class="btn {{ $s==='wait'?'btn-primary':'btn-ghost' }} btn-sm" data-tpl="d-{{ $x->no }}" data-title="{{ $s==='wait'?'Periksa Bukti':'Bukti Transfer' }} {{ $x->no }}" data-action="{{ route('admin.konfirmasi.decide',$x) }}">{{ $s==='wait'?'Periksa':'Lihat' }}</button>
<template id="d-{{ $x->no }}">
 <img class="preview preview--fit" src="{{ route('berkas.bukti',$x) }}" alt="Bukti transfer {{ $x->no }}">
 <dl class="kv"><dt>Pembeli</dt><dd>{{ $x->user->name }}</dd><dt>Total tagihan</dt><dd><strong>{{ \App\Support\Fmt::rp($x->total_bayar) }}</strong>@if($x->kode_unik)<br><small>termasuk kode unik {{ \App\Support\Fmt::rp($x->kode_unik) }}: cocokkan dengan mutasi rekening</small>@endif</dd>
 <dt>Pengirim</dt><dd>{{ $b->pengirim }} ({{ $b->bank }})</dd><dt>Diunggah</dt><dd>{{ \App\Support\Fmt::waktu($b->updated_at) }}</dd>
 <dt>Item</dt><dd>{{ $x->itemsText() }}</dd>@if($x->resep_path)<dt>Resep</dt><dd>Perlu verifikasi apoteker setelah dibayar</dd>@endif
 @if($s==='bad')<dt>Alasan ditolak</dt><dd>{{ $b->alasan }}</dd>@endif
 @if($b->pemeriksa)<dt>Diperiksa oleh</dt><dd>{{ $b->pemeriksa->name }}</dd>@endif</dl>
 @if($s==='wait')
 <label class="field"><span class="field__label">Alasan (wajib jika ditolak)</span><textarea name="alasan" rows="2" placeholder="Contoh: nominal tidak sesuai"></textarea></label>
 <div class="modal__act"><button type="button" class="btn btn-ghost" data-close>Batal</button><button name="aksi" value="tolak" class="btn btn-bad">Tolak</button><button name="aksi" value="ok" class="btn btn-primary">Konfirmasi pembayaran</button></div>
 @else<div class="modal__act"><button type="button" class="btn btn-ghost" data-close>Tutup</button></div>@endif
</template>@endif</td></tr>
@empty<tr class="empty-row"><td colspan="6">{{ $EMPTY[$tab] }}</td></tr>
@endforelse
</tbody></table></div></section>
@endsection
