@extends('layouts.admin')
@section('title','Pesanan Masuk')
@section('content')
<section class="panel"><div style="overflow-x:auto"><table class="ordertable"><thead><tr><th>No.</th><th>Pembeli</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@foreach($orders as $x)
<tr><td>{{ $x->no }}</td><td>{{ $x->user->name }}</td><td>{{ \App\Support\Fmt::rp($x->total) }}</td><td>{{ $x->bayar }}<br><small>{{ $x->kode }}</small></td><td>{!! \App\Support\Fmt::pill($x->status) !!}@if($x->resep_diverifikasi_at)<br><small>Resep: {{ $x->verifikator->name ?? '-' }}, {{ \App\Support\Fmt::waktu($x->resep_diverifikasi_at) }}@if($x->resep_catatan) · "{{ $x->resep_catatan }}"@endif</small>@endif</td>
<td class="acts">
@if($x->status==='Menunggu Verifikasi')
 <button class="btn btn-primary btn-sm" data-tpl="v-{{ $x->no }}" data-title="Verifikasi Resep {{ $x->no }}" data-action="{{ route('admin.pesanan.verifikasi',$x) }}">Verifikasi Resep</button>
 <template id="v-{{ $x->no }}"><p><strong>{{ $x->user->name }}</strong><br><small>{{ $x->itemsText() }}</small></p>
  @if($x->resep_path && $x->resepIsPdf())<p><a class="link link--strong" target="_blank" href="{{ route('berkas.resep',$x) }}">Buka resep (PDF)</a></p>
  @elseif($x->resep_path)<img class="preview" src="{{ route('berkas.resep',$x) }}" alt="Resep">
  @else<div class="noimg">Tidak ada file</div>@endif
  <p style="margin:.8rem 0 .3rem;font-weight:600;font-size:.88rem">Pemeriksaan apoteker</p>
  @foreach(['identitas'=>'Nama pasien pada resep sesuai pemesan','dokter'=>'Ada nama, tanda tangan/paraf, dan SIP dokter','tanggal'=>'Tanggal resep masih berlaku','obat'=>'Nama obat, dosis, dan jumlah sesuai pesanan'] as $k=>$l)
  <label class="checkbox" style="margin:.25rem 0"><input type="checkbox" name="cek[]" value="{{ $k }}" required><span>{{ $l }}</span></label>
  @endforeach
  <label class="field" style="margin-top:.7rem"><span class="field__label">Catatan (wajib jika ditolak)</span><input name="catatan" maxlength="255" placeholder="Contoh: resep sudah kedaluwarsa"></label>
  <div class="modal__act"><button type="button" class="btn btn-ghost" data-close>Batal</button><button name="aksi" value="tolak" class="btn btn-bad" formnovalidate>Tolak</button><button name="aksi" value="setuju" class="btn btn-primary">Setuju</button></div></template>
@elseif($x->next())
 <form method="POST" action="{{ route('admin.pesanan.status',$x) }}" style="display:inline">@csrf<button class="btn btn-ghost btn-sm">Tandai {{ $x->next() }}</button></form>
@elseif($x->metode==='TF' && $x->status==='Menunggu Pembayaran')
 <a class="btn btn-ghost btn-sm" href="{{ route('admin.konfirmasi') }}">Cek bukti</a>
@else —@endif
@if($x->resep_path)<a class="btn btn-ghost btn-sm" target="_blank" href="{{ route('berkas.resep',$x) }}">Lihat resep</a>@endif
@if($x->proof)<a class="btn btn-ghost btn-sm" target="_blank" href="{{ route('berkas.bukti',$x) }}">Lihat bukti</a>@endif
@if($x->metode==='COD' && !$x->lunas && $x->next())
 <form method="POST" action="{{ route('admin.pesanan.bayar',$x) }}" style="display:inline">@csrf<button class="btn btn-primary btn-sm">Terima Bayaran</button></form>
@endif
</td></tr>
@endforeach
</tbody></table></div></section>
@endsection
