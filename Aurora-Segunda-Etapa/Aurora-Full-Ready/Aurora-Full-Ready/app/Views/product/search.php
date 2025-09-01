<h1><?=$t('product.search_title')?></h1>
<form class="search" method="get" action="/search">
  <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="<?=$t('product.search_ph')?>" />
  <button type="submit"><?=$t('actions.search')?></button>
</form>
<?php if (!empty($products)): ?>
<table>
  <thead><tr><th><?=$t('product.name')?></th><th><?=$t('product.price')?></th><th><?=$t('product.stock')?></th><th><?=$t('actions.add')?></th></tr></thead>
  <tbody>
    <?php foreach ($products as $p): ?>
    <tr>
      <td><?= htmlspecialchars($p['name']) ?></td>
      <td>R$ <?= number_format($p['price'], 2, ',', '.') ?></td>
      <td><?= (int)$p['stock'] ?></td>
      <td><button onclick="addToCart(<?= (int)$p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= (float)$p['price'] ?>)"><?=$t('actions.add')?></button></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
<?php elseif (($q ?? '') !== ''): ?>
  <p><?=$t('product.no_results')?></p>
<?php endif; ?>

<script>
function getCart(){ return JSON.parse(localStorage.getItem('aurora_cart')||'[]'); }
function saveCart(c){ localStorage.setItem('aurora_cart', JSON.stringify(c)); showCartCount(); }
function addToCart(id,name,price){
  const c = getCart();
  const it = c.find(x=>x.product_id===id);
  if(it) it.quantity += 1; else c.push({product_id:id, name, unit_price:price, quantity:1});
  saveCart(c);
  toast('<?=$t('cart.added')?>','success');
}
function showCartCount(){
  const el=document.getElementById('cart-count'); if(!el) return; const c=getCart(); el.textContent = c.reduce((s,i)=>s+i.quantity,0);
}
document.addEventListener('DOMContentLoaded', showCartCount);
</script>
