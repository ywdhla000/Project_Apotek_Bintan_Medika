@php
 $o=$order; $cod=$o->metode==='COD'; $b=$o->proof;
@endphp
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Struk Pesanan — Bintan Medika</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<style>
.sw{max-width:420px;margin:1.5rem auto;padding:0 1rem}
.struk{background:#fff;border:1px solid var(--line);border-radius:22px;padding:1.6rem;box-shadow:var(--shadow);position:relative;overflow:hidden}
.struk h1{font-size:1.2rem;text-align:center}.struk .sub{text-align:center;color:var(--muted);font-size:.8rem;margin-bottom:1rem}
.struk hr{border:0;border-top:1px dashed var(--line);margin:.9rem 0}
.r{display:flex;justify-content:space-between;gap:1rem;font-size:.88rem;padding:.15rem 0}
.big{text-align:center;margin:.8rem 0}.big small{display:block;color:var(--muted);font-size:.75rem}.big b{font-size:2rem;letter-spacing:.08em;color:var(--blue-d)}
.note{border-radius:14px;padding:.8rem 1rem;font-size:.85rem;margin-top:.9rem}
.note--ok{background:#e1ecfd;color:var(--blue)}.note--wait{background:#fff4e5;color:var(--warn)}.note--bad{background:var(--red-soft);color:#8a1d25}
.sact{display:flex;gap:.6rem;justify-content:center;margin-top:1rem}
@media print{.sact{display:none}body{background:#fff}.struk{box-shadow:none}}
</style></head>
<body><main class="sw"><div class="struk">
<h1>Bintan Medika</h1><p class="sub">Apotik &amp; Toko Sehat · Struk Pesanan</p>
<div class="big"><small>{{ $cod ? 'No. Antrian' : 'Kode Struk' }}</small><b>{{ $cod ? $o->antri : $o->kode }}</b></div>
<div class="r"><span>Kode unik</span><strong>{{ $o->kode }}</strong></div><div class="r"><span>No. Pesanan</span><span>{{ $o->no }}</span></div>
<div class="r"><span>Pembeli</span><span>{{ $o->user->name }}</span></div><div class="r"><span>Tanggal</span><span>{{ \App\Support\Fmt::waktu($o->created_at) }}</span></div><hr>
@foreach($o->items as $i)<div class="r"><span>{{ $i->nama }} ×{{ $i->qty }}</span><span>{{ \App\Support\Fmt::rp($i->harga*$i->qty) }}</span></div>@endforeach
<hr>
<div class="r" style="font-weight:700"><span>Total</span><span>{{ \App\Support\Fmt::rp($o->total) }}</span></div>
@if($o->kode_unik)<div class="r"><span>Kode unik transfer</span><span>+ {{ \App\Support\Fmt::rp($o->kode_unik) }}</span></div><div class="r" style="font-weight:700"><span>Total transfer</span><span>{{ \App\Support\Fmt::rp($o->total_bayar) }}</span></div>@endif
<div class="r"><span>Metode</span><span>{{ ['QR'=>'QR','TF'=>'Transfer bank','COD'=>'COD'][$o->metode] }}</span></div>

@if($o->status==='Ditolak')
 <div class="note note--bad"><strong>Resep ditolak apoteker.</strong><br>Pesanan dibatalkan dan stok dikembalikan.</div>
@elseif($o->metode==='QR')
 @if($o->lunas)
 <div class="note note--ok"><strong>✔ Sudah dibayar via QR.</strong><br>Pesanan diproses setelah verifikasi (jika ada resep).</div>
 @elseif($o->status==='Hangus')
 <div class="note note--bad"><strong>QR kedaluwarsa.</strong><br>Batas waktu pembayaran terlewat. Silakan buat pesanan baru.</div>
 @else
 <div class="note note--wait"><strong>Menunggu pembayaran QR.</strong> Pindai QR di bawah dengan aplikasi pembayaranmu. Berlaku sampai {{ \App\Support\Fmt::waktu($o->expired_at) }}.
  <div id="qrpay" style="text-align:center;margin:.7rem 0 .2rem"></div>
  @if(config('bintan.qr_simulasi'))
  <form method="POST" action="{{ route('simulasi.bayar',$o) }}" style="text-align:center">@csrf<button class="btn btn-primary btn-sm" type="submit">Simulasi: tandai sudah dibayar</button></form>
  <small style="display:block;text-align:center;margin-top:.3rem">Mode simulasi. Pada sistem nyata, status berubah otomatis setelah pembayaran diterima.</small>
  @endif
 </div>
 @endif
@elseif($o->metode==='TF')
 @if($o->lunas)<div class="note note--ok"><strong>✔ Transfer sudah dikonfirmasi.</strong></div>
 @elseif($b && $b->state==='wait')<div class="note note--wait"><strong>Bukti transfer menunggu konfirmasi admin.</strong></div>
 @else<div class="note note--wait"><strong>Menunggu bukti transfer.</strong>@if($b && $b->state==='bad')<br>Bukti sebelumnya ditolak: {{ $b->alasan }}@endif<br><a class="link link--strong" href="{{ route('bukti.show',$o) }}">Upload bukti transfer →</a></div>@endif
@elseif($o->status==='Hangus')
 <div class="note note--bad"><strong>Struk hangus.</strong><br>Melewati batas 24 jam tanpa pembayaran. Silakan buat pesanan baru.</div>
@elseif($o->lunas)
 <div class="note note--ok"><strong>✔ Pembayaran COD sudah diterima.</strong></div>
@else
 <div class="note note--wait"><strong>Bayar di apotek (COD).</strong> Tunjukkan struk ini ke kasir saat mengambil obat.<br>Berlaku sampai {{ \App\Support\Fmt::waktu($o->expired_at) }}, sisa <b id="cd" data-exp="{{ $o->expired_at->getTimestamp()*1000 }}"></b>. Lewat dari itu pesanan hangus.</div>
@endif

@if($o->status==='Siap Diambil')<div class="note note--ok"><strong>Pesanan siap diambil di apotek.</strong> Tunjukkan QR ini ke apoteker.</div>@endif
@unless($o->metode==='QR' && !$o->lunas)<div id="qrz" style="text-align:center;margin-top:1rem"></div>@endunless
</div>
<div class="sact"><a href="{{ route('riwayat') }}" class="btn btn-ghost">Riwayat</a><a href="{{ route('etalase') }}" class="btn btn-ghost">Etalase</a><button class="btn btn-primary" onclick="print()">Cetak</button></div></main>
<script src="{{ asset('assets/js/qrcode.js') }}"></script>
<script>
(function(){
 const q=qrcode(0,'M');q.addData(@json($o->no));q.make();
 const z=document.getElementById('qrz');if(z)z.innerHTML='<img src="'+q.createDataURL(5,0)+'" width="140" height="140" alt="QR pesanan" style="image-rendering:pixelated"><small style="display:block;color:var(--muted);font-size:.75rem;margin-top:.3rem">Tunjukkan QR ini ke apoteker saat mengambil obat</small>';
 const qp=document.getElementById('qrpay');
 if(qp){const q2=qrcode(0,'M');q2.addData('BMPAY-'+@json($o->kode));q2.make();qp.innerHTML='<img src="'+q2.createDataURL(5,0)+'" width="160" height="160" alt="QR pembayaran" style="image-rendering:pixelated;background:#fff">'}
 const e=document.getElementById('cd');if(!e)return;const x=+e.dataset.exp;
 function t(){const ms=Math.max(0,x-Date.now());e.textContent=((ms/36e5)|0)+'j '+((ms/6e4%60)|0)+'m '+((ms/1e3%60)|0)+'d';
  if(ms<=0&&!sessionStorage.getItem('rl'+x)){sessionStorage.setItem('rl'+x,1);location.reload()}}
 t();setInterval(t,1000);
})();
</script></body></html>
