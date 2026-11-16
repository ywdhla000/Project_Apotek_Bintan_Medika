@extends('layouts.admin')
@section('title','Data Supplier')
@section('content')
<section class="panel">
<div class="panel__head"><h2 class="panel__title">Daftar</h2>
<button class="btn btn-primary btn-sm" data-tpl="t-sup" data-title="Tambah Data Supplier" data-action="{{ route('admin.supplier.store') }}">+ Tambah</button></div>
<div style="overflow-x:auto"><table class="ordertable"><thead><tr><th>Nama</th><th>Kontak</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody>
@foreach($suppliers as $s)
<tr><td>{{ $s->nama }}</td><td>{{ $s->kontak }}</td><td>{{ $s->alamat }}</td>
<td class="acts"><button class="btn btn-ghost btn-sm" data-tpl="t-sup" data-title="Edit Data Supplier" data-method="PUT" data-action="{{ route('admin.supplier.update',$s) }}" data-row="{{ json_encode(['nama'=>$s->nama,'kontak'=>$s->kontak,'alamat'=>$s->alamat]) }}">Edit</button>
<form method="POST" action="{{ route('admin.supplier.destroy',$s) }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-bad btn-sm">Hapus</button></form></td></tr>
@endforeach
</tbody></table></div></section>
<template id="t-sup">
<label class="field"><span class="field__label">Nama supplier</span><input name="nama" required></label>
<label class="field"><span class="field__label">Kontak</span><input name="kontak" required></label>
<label class="field"><span class="field__label">Alamat</span><input name="alamat" required></label>
<div class="modal__act"><button type="button" class="btn btn-ghost" data-close>Batal</button><button class="btn btn-primary">Simpan</button></div>
</template>
@endsection
