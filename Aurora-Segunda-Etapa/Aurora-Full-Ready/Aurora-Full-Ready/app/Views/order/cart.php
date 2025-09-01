<h1><?=$t('cart.title')?></h1>
<div id="cart-area"></div>
<div style="margin-top:12px">
  <button onclick="checkout()"><?=$t('cart.checkout')?></button>
</div>
<script>
function getCart(){ return JSON.parse(localStorage.getItem('aurora_cart')||'[]'); }
function saveCart(c){ localStorage.setItem('aurora_cart', JSON.stringify(c)); render(); }
function render(){
  const c = getCart();
  const area = document.getElementById('cart-area');
  if(c.length===0){ area.innerHTML = '<p><?=$t('cart.empty')?></p>'; return; }
  let html = '<table><thead><tr><th><?=$t('product.name')?></th><th><?=$t('product.price')?></th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>';
  let total=0;
  c.forEach(it=>{ const sub=it.unit_price*it.quantity; total+=sub; html += `<tr><td>${it.name}</td><td>R$ ${it.unit_price.toFixed(2)}</td><td>${it.quantity}</td><td>R$ ${sub.toFixed(2)}</td></tr>`; });
  html += `</tbody></table><div><strong><?=$t('cart.total')?>: R$ ${total.toFixed(2)}</strong></div>`;
  area.innerHTML = html;
}
function checkout(){
  const c = getCart();
  if(c.length===0){ toast('<?=$t('cart.empty')?>','error'); return; }
  fetch('/checkout', { method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({ items: c, total: c.reduce((s,i)=>s+i.unit_price*i.quantity,0) }) })
    .then(r=>r.json()).then(j=>{ if(j.ok){ localStorage.removeItem('aurora_cart'); toast('<?=$t('order.placed')?>','success'); window.location='/orders'; } else if(j.error==='not_authenticated'){ toast('<?=$t('auth.login_required')?>','error'); window.location='/auth/login'; } else { toast('Erro','error'); } })
    .catch(()=> toast('Erro','error'));
}
document.addEventListener('DOMContentLoaded', render);
</script>
