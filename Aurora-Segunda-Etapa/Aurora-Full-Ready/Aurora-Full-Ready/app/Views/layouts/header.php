<?php
use App\Core\Lang;
?><!doctype html>
<html lang="<?= htmlspecialchars(Lang::current()) ?>">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Aurora</title>
  <link rel="stylesheet" href="/assets/app.css" />
  <script>
    function toast(msg, type='info') {
      const t = document.createElement('div');
      t.className = 'toast ' + type;
      t.textContent = msg;
      document.body.appendChild(t);
      setTimeout(()=> t.classList.add('show'), 10);
      setTimeout(()=> { t.classList.remove('show'); setTimeout(()=> t.remove(), 300); }, 3500);
    }
    window.addEventListener('aurora-read-error', async (ev) => {
      try {
        await fetch('/errors/log', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(ev.detail || {source:'reader', message:'Unknown read error'}) });
        toast('Problema na leitura do item. Verifique o código/etiqueta.', 'error');
      } catch(e) { console.error(e); }
    });
  </script>
  <style>body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:0}header{display:flex;gap:12px;align-items:center;padding:12px 18px;background:#071022;color:#fff}a{color:inherit;text-decoration:none} .container{max-width:1100px;margin:18px auto;padding:0 16px} .search{display:flex;gap:8px} input[type="text"]{padding:8px 10px;border:1px solid #ccc;border-radius:8px;flex:1} button{padding:8px 12px;border:0;border-radius:10px;background:#ff6a00;color:#fff;cursor:pointer} table{width:100%;border-collapse:collapse;margin-top:16px} th,td{border-bottom:1px solid #eee;padding:10px;text-align:left} .toast{position:fixed;bottom:20px;right:20px;background:#333;color:#fff;padding:10px 14px;border-radius:8px;opacity:0;transform:translateY(8px);transition:all .3s} .toast.show{opacity:1;transform:translateY(0)} .toast.error{background:#b00020} .toast.success{background:#0a7d32} .nav-right{margin-left:auto;display:flex;gap:12px;align-items:center}</style>
</head>
<body>
<header>
  <a href="/"><strong>Aurora</strong></a>
  <a href="/search"><?=$t('nav.search')?></a>
  <a href="/orders"><?=$t('nav.orders')?></a>
  <div class="nav-right">
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="/auth/logout"><?=$t('auth.logout')?></a>
    <?php else: ?>
      <a href="/auth/login"><?=$t('auth.login')?></a>
      <a href="/auth/register"><?=$t('auth.register')?></a>
    <?php endif; ?>
    <a href="/lang?lang=pt">PT</a> | <a href="/lang?lang=en">EN</a>
  </div>
</header>
<div class="container">
