// Modal generik admin: tombol [data-tpl] memuat <template id=...> ke dalam #mb dan mengatur action form.
const $=id=>document.getElementById(id);
document.addEventListener('click',e=>{
  const b=e.target.closest('[data-tpl]');
  if(b){
    $('mt').textContent=b.dataset.title||'';
    $('mb').innerHTML=document.getElementById(b.dataset.tpl).innerHTML;
    $('mf').action=b.dataset.action;$('mm').value=b.dataset.method||'POST';
    if(b.dataset.row){const r=JSON.parse(b.dataset.row);
      $('mf').querySelectorAll('[name]').forEach(el=>{if(el.name!=='_token'&&el.name!=='_method'&&r[el.name]!=null)el.value=r[el.name]})}
    $('m').classList.add('is-open');return}
  if(e.target.closest('[data-close]')||e.target===$('m'))$('m').classList.remove('is-open');
});
document.addEventListener('keydown',e=>{if(e.key==='Escape')$('m').classList.remove('is-open')});
