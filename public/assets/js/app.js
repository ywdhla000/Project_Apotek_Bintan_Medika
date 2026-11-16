// Util kecil bersama (pengganti BM.toast / BM.esc dari versi localStorage)
function toast(m){const t=document.getElementById('toast');if(!t)return;t.textContent=m;t.classList.add('is-show');clearTimeout(t._t);t._t=setTimeout(()=>t.classList.remove('is-show'),2200)}
const esc=s=>String(s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const bell=document.getElementById('bell');if(bell)bell.onclick=()=>document.getElementById('nl').classList.toggle('is-open');
