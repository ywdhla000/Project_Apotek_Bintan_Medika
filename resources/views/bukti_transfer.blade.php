@extends('layouts.app')
@section('title','Upload Bukti Transfer')
@push('css')<link rel="stylesheet" href="{{ asset('assets/css/pembayaran.css') }}">@endpush
@php
 $x=$order; $b=$x->proof; $state=$b->state ?? 'none'; $can=in_array($state,['none','bad']); $bank=config('bintan.bank');
 $steps=[
  ['Upload bukti transfer', $can?'now':'done', in_array($state,['wait','ok'])?'Terkirim '.\App\Support\Fmt::waktu($b->updated_at):'Pilih foto bukti di bawah'],
  ['Admin memeriksa pembayaran', $state==='wait'?'now':($state==='ok'?'done':''), 'Biasanya selesai dalam beberapa jam'],
  ['Pesanan diproses', $state==='ok'?'done':'', $state==='ok'?'Pembayaran dikonfirmasi':'Setelah pembayaran dikonfirmasi'],
 ];
@endphp
@section('content')
<h1 style="margin-bottom:1rem">Upload Bukti Transfer</h1>
<div class="cols">
<section class="bx"><h2>Detail Pembayaran</h2>
 <div class="sum"><span>No. Pesanan</span><span>{{ $x->no }}</span></div>
 <div class="sum"><span>Pembeli</span><span>{{ $x->user->name }}</span></div>
 <div class="sum sum--t"><span>Total transfer</span><span class="total">{{ \App\Support\Fmt::rp($x->total_bayar) }}</span></div>
 <div class="bank"><small>Transfer ke {{ $bank['nama'] }}</small><strong id="rek">{{ $bank['norek'] }}</strong><small>a.n. {{ $bank['an'] }}</small>
  <button class="btn btn-ghost btn-sm copy" id="cp" type="button">Salin nomor rekening</button></div>
 <p style="font-size:.82rem;color:var(--muted)">@if($x->kode_unik)Nominal sudah termasuk <b>kode unik {{ \App\Support\Fmt::rp($x->kode_unik) }}</b>. Transfer <b>persis</b> sesuai nominal di atas (jangan dibulatkan) agar pembayaran cepat dikonfirmasi.@else Transfer sesuai nominal total agar pembayaran cepat dikonfirmasi.@endif</p>
 <ol class="steps">@foreach($steps as $i=>$s)<li class="{{ $s[1] }}"><i>{{ $s[1]==='done'?'✓':$i+1 }}</i><span>{{ $s[0] }}<small>{{ $s[2] }}</small></span></li>@endforeach</ol>
</section>
<section class="bx"><h2>Bukti Transfer</h2>
 @if($state==='bad')<div class="alert alert--bad"><strong>Bukti transfer ditolak.</strong><br>{{ $b->alasan ?: 'Bukti tidak sesuai.' }} Silakan unggah ulang.</div>@endif
 @if($state==='wait')<div class="alert alert--wait"><strong>Menunggu konfirmasi admin.</strong><br>Bukti transfer sudah kami terima. Anda akan melihat status terbarunya di riwayat pesanan.</div>@endif
 @if($state==='ok')<div class="alert alert--ok"><strong>Pembayaran dikonfirmasi.</strong><br>Pesanan Anda sedang diproses{{ $x->resep_path ? ' setelah resep diverifikasi apoteker' : '' }}.</div>@endif

 @if($can)
 <form method="POST" action="{{ route('bukti.store',$x) }}" enctype="multipart/form-data">@csrf
  <label class="field"><span class="field__label">Nama pemilik rekening pengirim</span><input name="pengirim" type="text" placeholder="Sesuai nama di rekening" value="{{ old('pengirim',$b->pengirim ?? '') }}" required></label>
  <label class="field"><span class="field__label">Bank asal</span><select name="bank">@foreach($banks as $bk)<option @selected(old('bank')===$bk)>{{ $bk }}</option>@endforeach</select></label>
  <label class="drop" id="drop"><input type="file" name="bukti" id="f" accept="image/*" required><b>Pilih foto bukti transfer</b>JPG atau PNG, maksimal 5 MB.</label>
  <div id="pv"></div>
  <button class="btn btn-primary btn-block" type="submit">Kirim bukti transfer</button>
 </form>
 @else
  <img class="preview preview--fit" src="{{ route('berkas.bukti',$x) }}" alt="Bukti transfer">
  <p style="font-size:.85rem;color:var(--muted);margin-top:.6rem">Pengirim: {{ $b->pengirim }} · {{ $b->bank }}</p>
  <div style="display:flex;gap:.6rem;margin-top:1rem"><a class="btn btn-primary" href="{{ route('struk',$x) }}">Lihat struk</a><a class="btn btn-ghost" href="{{ route('riwayat') }}">Riwayat</a></div>
 @endif
</section></div>
@endsection
@push('js')
<script>
document.getElementById('cp').onclick=()=>{const t=@json(str_replace(' ','',$bank['norek']));(navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(()=>toast('Nomor rekening disalin'),()=>toast('Salin manual: '+t))};
const f=document.getElementById('f');
if(f)f.onchange=()=>{const file=f.files[0],pv=document.getElementById('pv');pv.innerHTML='';if(!file)return;
 if(!file.type.startsWith('image/')||file.size>5*1024*1024){toast('File harus gambar dan maksimal 5 MB');f.value='';return}
 const img=new Image();img.className='preview';img.alt='Pratinjau bukti transfer';img.src=URL.createObjectURL(file);pv.append(img)};
</script>
@endpush
