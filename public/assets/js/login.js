// Hanya toggle tab Masuk/Daftar. Validasi & autentikasi dikerjakan Laravel.
const $=id=>document.getElementById(id);
function show(tab){
  $('formMasuk').hidden=tab!=='masuk';$('formDaftar').hidden=tab!=='daftar';
  document.querySelectorAll('.authtabs__btn').forEach(b=>{const on=b.dataset.tab===tab;b.classList.toggle('is-active',on);b.setAttribute('aria-selected',on)});
}
document.querySelectorAll('.authtabs__btn').forEach(b=>b.addEventListener('click',()=>show(b.dataset.tab)));
document.querySelectorAll('[data-goto]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();show(a.dataset.goto)}));
