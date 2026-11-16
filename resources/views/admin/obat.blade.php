@extends('layouts.admin')
@section('title','Data Obat')
@section('content')
<section class="panel">
@if(count($alerts))<div class="alertbox"><strong>{{ count($alerts) }} peringatan:</strong> {{ implode(' · ',$alerts) }}</div>@endif
<div class="panel__head"><h2 class="panel__title">Daftar</h2>
<button class="btn btn-primary btn-sm" data-tpl="t-obat" data-title="Tambah Data Obat" data-action="{{ route('admin.obat.store') }}">+ Tambah</button></div>
<div style="overflow-x:auto"><table class="ordertable"><thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Kadaluarsa</th><th>Aksi</th></tr></thead><tbody>
@foreach($obats as $o)
<tr><td>@if($o->gambar_url)<img src="{{ $o->gambar_url }}" alt="" width="36" height="36" style="display:inline-block;vertical-align:middle;margin-right:.5rem;border-radius:8px;object-fit:contain;background:#fff;border:1px solid var(--line)">@endif{{ $o->nama }}@if($o->resep) <span class="tag">Resep</span>@endif</td><td>{{ $o->kategori }}</td><td>{{ \App\Support\Fmt::rp($o->harga) }}</td>
<td>@if($o->stok<=10)<span class="pill pill--wait">{{ $o->stok }}</span>@else{{ $o->stok }}@endif</td><td>{{ $o->exp->format('Y-m-d') }}</td>
<td class="acts"><button class="btn btn-ghost btn-sm" data-tpl="t-obat" data-title="Edit Data Obat" data-method="PUT" data-action="{{ route('admin.obat.update',$o) }}"
 data-row="{{ json_encode(['nama'=>$o->nama,'kategori'=>$o->kategori,'harga'=>$o->harga,'stok'=>$o->stok,'exp'=>$o->exp->format('Y-m-d'),'supplier_id'=>$o->supplier_id,'kegunaan'=>$o->kegunaan,'dosis'=>$o->dosis,'peringatan'=>$o->peringatan]) }}">Edit</button>
<form method="POST" action="{{ route('admin.obat.destroy',$o) }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-bad btn-sm">Hapus</button></form></td></tr>
@endforeach
</tbody></table></div></section>

<template id="t-obat">
<label class="field"><span class="field__label">Nama obat</span><input name="nama" required></label>
<label class="field"><span class="field__label">Kategori</span><select name="kategori">@foreach(\App\Models\Obat::KATEGORI as $k)<option>{{ $k }}</option>@endforeach</select></label>
<label class="field"><span class="field__label">Harga (Rp)</span><input name="harga" type="number" min="0" required></label>
<label class="field"><span class="field__label">Stok</span><input name="stok" type="number" min="0" required></label>
<label class="field"><span class="field__label">Kadaluarsa</span><input name="exp" type="date" required></label>
<label class="field"><span class="field__label">Supplier</span><select name="supplier_id"><option value="">— tanpa supplier —</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->nama }}</option>@endforeach</select></label>
<label class="field"><span class="field__label">Foto obat (JPG/PNG/WEBP, maks 2 MB)</span><input name="gambar" type="file" accept="image/*"><small style="color:var(--muted)">Saat edit: kosongkan jika tidak ingin mengganti foto.</small></label>
<label class="field"><span class="field__label">Kegunaan (tampil di detail obat)</span><textarea name="kegunaan" rows="3"></textarea></label>
<label class="field"><span class="field__label">Dosis &amp; aturan pakai</span><textarea name="dosis" rows="3"></textarea></label>
<label class="field"><span class="field__label">Peringatan</span><textarea name="peringatan" rows="3"></textarea></label>
<div class="modal__act"><button type="button" class="btn btn-ghost" data-close>Batal</button><button class="btn btn-primary">Simpan</button></div>
</template>
@endsection
