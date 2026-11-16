@extends('layouts.app')
@section('title','Riwayat Pesanan')
@push('css')<link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">@endpush
@section('content')
<h1 style="margin-bottom:1rem">Riwayat Pesanan</h1>
<section class="panel"><div style="overflow-x:auto"><table class="ordertable"><thead><tr><th>No.</th><th>Tanggal</th><th>Item</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Struk</th></tr></thead><tbody>
@foreach($orders as $x)
<tr><td>{{ $x->no }}</td><td>{{ $x->created_at->format('Y-m-d') }}</td><td>{{ $x->itemsText() }}</td><td>{{ \App\Support\Fmt::rp($x->total) }}</td><td>{{ $x->bayar }}</td><td>{!! \App\Support\Fmt::pill($x->status) !!}</td>
<td><a class="link link--strong" href="{{ route('struk',$x) }}">Lihat</a>@if($x->metode==='TF' && (!$x->proof || $x->proof->state==='bad')) · <a class="link link--strong" href="{{ route('bukti.show',$x) }}">Upload bukti</a>@endif</td></tr>
@endforeach
</tbody></table></div>
@if($orders->isEmpty())<p class="empty">Belum ada pesanan.</p>@endif</section>
@endsection
