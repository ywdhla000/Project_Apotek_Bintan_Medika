// Scan QR admin. Dimodifikasi dari scan_qr.html: pencarian & aksi lewat server (bukan localStorage).
// Catatan: $ dan esc() datang dari admin.js / app.js.
const cfg=document.getElementById('scanApp').dataset;
const fmtT=t=>new Date(t).toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit'});
let stream=null,timer=0,det=null,busy=false,last={t:'',at:0},facing='environment',hist=[];

function say(t,bad){$('msg').textContent=t;$('msg').classList.toggle('bad',!!bad)}
function chip(on){$('cs').textContent=on?'Kamera aktif':'Kamera mati';$('cs').className='pill '+(on?'pill--ok':'pill--idle')}

/* ---------- pencarian pesanan (ke server) ---------- */
function norm(s){s=String(s||'').trim();try{const u=new URL(s);const n=u.searchParams.get('no');if(n)s=n}catch(e){}return s.toUpperCase()}
async function findOrder(txt){const t=norm(txt);if(!t)return null;
 try{const r=await fetch(cfg.cari+'?q='+encodeURIComponent(t),{headers:{Accept:'application/json'}});if(!r.ok)return null;return (await r.json()).order||null}catch(e){return null}}
async function post(url){const r=await fetch(url,{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':cfg.csrf}});if(!r.ok)throw new Error();return r.json()}

/* ---------- kamera ---------- */
async function loadJsQR(){if(window.jsQR)return true;
 return new Promise(r=>{const s=document.createElement('script');s.src=cfg.jsqr;s.onload=()=>r(true);s.onerror=()=>r(false);document.head.append(s)})}
async function prepDecoder(){if('BarcodeDetector' in window){try{det=new BarcodeDetector({formats:['qr_code']});return true}catch(e){}}
 return loadJsQR()}
async function decode(src,w,h){
 if(det){const r=await det.detect(src);return r[0]?r[0].rawValue:''}
 if(window.jsQR){const c=$('cv'),x=c.getContext('2d',{willReadFrequently:true});c.width=w;c.height=h;x.drawImage(src,0,0,w,h);const d=x.getImageData(0,0,w,h),q=jsQR(d.data,w,h);return q?q.data:''}
 return ''}

async function start(){
 if(!navigator.mediaDevices||!navigator.mediaDevices.getUserMedia)return say('Browser ini tidak mendukung kamera. Gunakan input manual atau foto QR.',true);
 say('Meminta izin kamera…');
 try{stream=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:facing}},audio:false})}
 catch(e){const m={NotAllowedError:'Izin kamera ditolak. Aktifkan izin kamera di pengaturan browser, lalu coba lagi.',NotFoundError:'Kamera tidak ditemukan di perangkat ini.',NotReadableError:'Kamera sedang dipakai aplikasi lain. Tutup aplikasi itu, lalu coba lagi.'};
  return say(m[e.name]||'Kamera tidak bisa dibuka. Pastikan halaman dibuka lewat HTTPS atau localhost.',true)}
 const v=$('vid');v.srcObject=stream;await v.play().catch(()=>{});
 if(!await prepDecoder()){say('Pemindai belum siap. Gunakan input manual.',true)}
 $('vf').classList.add('on');$('go').hidden=true;$('stop').hidden=false;$('flip').hidden=false;chip(true);say('Arahkan QR ke dalam bingkai.');
 tick()}

function stop(){clearTimeout(timer);timer=0;if(stream){stream.getTracks().forEach(t=>t.stop());stream=null}
 $('vid').srcObject=null;$('vf').classList.remove('on');$('go').hidden=false;$('stop').hidden=true;$('flip').hidden=true;chip(false)}

async function tick(){if(!stream)return;const v=$('vid');
 if(v.readyState>=2&&!busy&&(det||window.jsQR)){busy=true;let txt='';try{txt=await decode(v,v.videoWidth,v.videoHeight)}catch(e){}busy=false;
  if(txt&&!(txt===last.t&&Date.now()-last.at<2500)){last={t:txt,at:Date.now()};if(await handle(txt,'kamera'))return}}
 if(stream)timer=setTimeout(tick,200)}

$('go').onclick=start;$('stop').onclick=()=>{stop();say('Kamera dimatikan.')};
$('flip').onclick=()=>{facing=facing==='environment'?'user':'environment';stop();start()};
addEventListener('pagehide',stop);

/* ---------- input manual & foto ---------- */
$('cari').onclick=()=>{const t=$('manual').value;if(!t.trim())return say('Ketik nomor pesanan dulu.',true);handle(t,'manual')};
$('manual').onkeydown=e=>{if(e.key==='Enter')$('cari').click()};
$('img').onchange=async e=>{const f=e.target.files[0];e.target.value='';if(!f)return;
 if(!await prepDecoder())return say('Pemindai belum siap. Cek koneksi internet.',true);
 try{const bm=await createImageBitmap(f);const t=await decode(bm,bm.width,bm.height);t?handle(t,'foto'):say('QR tidak terbaca di foto ini. Coba foto yang lebih jelas.',true)}
 catch(err){say('Foto tidak bisa dibaca.',true)}};

/* ---------- hasil ---------- */
async function handle(txt,via){const x=await findOrder(txt);
 if(!x){say(via==='manual'?'Nomor pesanan tidak ditemukan: '+String(txt).slice(0,40):'QR terbaca, tetapi tidak cocok dengan pesanan mana pun.',true);showNone(txt,via);return false}
 if(stream)stop();say('Pesanan '+x.no+' ditemukan.');
 hist.unshift({no:x.no,at:Date.now(),via});hist=hist.slice(0,6);drawHist();show(x);return true}

function stBadge(s){const c=/Menunggu|Siap Diambil|Diproses/.test(s)?'pill--wait':/Selesai/.test(s)?'pill--ok':/Ditolak|Hangus/.test(s)?'pill--bad':'pill--idle';return `<span class="pill ${c}">${esc(s)}</span>`}

function showNone(t,via){$('res').innerHTML=`<div class="rnote rnote--bad"><strong>Pesanan tidak ditemukan.</strong><br>${via==='manual'?'Yang dicari':'Isi QR'}: ${esc(String(t).slice(0,60))}<br>${via==='manual'?'Periksa ejaan nomor pesanan, lalu coba lagi.':'Pastikan struk berasal dari Bintan Medika, lalu pindai ulang.'}</div>`}

function show(x){
 const cod=x.metode==='COD',lunas=x.lunas;let note='',acts='';
 if(x.status==='Menunggu Verifikasi')note=`<div class="rnote rnote--wait"><strong>Resep belum diverifikasi.</strong> Verifikasi resep di halaman Pesanan sebelum pesanan diserahkan.</div>`,acts=`<a class="btn btn-primary" href="${esc(cfg.pesanan)}">Buka halaman Pesanan</a>`;
 else if(x.status==='Menunggu Pembayaran')note=`<div class="rnote rnote--wait"><strong>${x.metode==='QR'?'Pembayaran QR belum diterima.':'Pembayaran transfer belum dikonfirmasi.'}</strong></div>`,acts=x.metode==='TF'?`<a class="btn btn-primary" href="${esc(cfg.konfirmasi)}">Buka Konfirmasi Pembayaran</a>`:'';
 else if(x.status==='Hangus'||x.status==='Ditolak')note=`<div class="rnote rnote--bad"><strong>Pesanan ${esc(x.status.toLowerCase())}.</strong> Tidak bisa diserahkan.</div>`;
 else if(x.status==='Selesai')note=`<div class="rnote rnote--ok"><strong>✔ Pesanan sudah selesai.</strong></div>`;
 else{ if(cod&&!lunas)note=`<div class="rnote rnote--wait"><strong>COD belum dibayar.</strong> Terima pembayaran ${esc(x.rp)} saat obat diambil.</div>`,acts+=`<button class="btn btn-primary" data-a="bayar">Terima bayaran</button>`;
  if(x.next)acts+=`<button class="btn ${cod&&!lunas?'btn-ghost':'btn-primary'}" data-a="next">Tandai ${esc(x.next)}</button>`}
 $('res').innerHTML=`<div class="panel__head"><h2 class="panel__title">${esc(x.no)}</h2>${stBadge(x.status)}</div>
 <dl class="kv"><dt>Pembeli</dt><dd>${esc(x.pembeli)}</dd><dt>Item</dt><dd>${x.items.map(i=>esc(i.nama)+' ×'+i.qty).join(', ')}</dd>
 <dt>Total</dt><dd><strong>${esc(x.rp)}</strong></dd><dt>Pembayaran</dt><dd>${esc(x.bayar)}</dd></dl>
 ${note}<div class="racts">${acts}<button class="btn btn-ghost" data-a="again">Scan lagi</button></div>`;
 $('res').onclick=async e=>{const b=e.target.closest('button');if(!b)return;const a=b.dataset.a;
  if(a==='again'){$('res').innerHTML='<p class="placeholder">Hasil pemindaian akan tampil di sini.</p>';$('manual').value='';return start()}
  try{
   if(a==='bayar'){show(await post(x.url_bayar));toast('Pembayaran dicatat')}
   if(a==='next'){const u=await post(x.url_status);show(u);toast('Status diperbarui: '+u.status)}
  }catch(err){toast('Aksi gagal. Muat ulang halaman lalu coba lagi.')}}}

function drawHist(){$('hist').innerHTML=hist.length?hist.map(h=>`<li><span>${esc(h.no)} <small>via ${h.via}</small></span><small>${fmtT(h.at)}</small></li>`).join(''):'<li><small>Belum ada pemindaian pada sesi ini.</small></li>'}
