<h1><?=$t('auth.register')?></h1>
<?php if (!empty($error) && $error==='email_exists'): ?>
  <p style="color:red"><?=$t('auth.email_exists')?></p>
<?php endif; ?>
<form method="post" action="/auth/register">
  <div><label><?=$t('auth.name')?></label><input type="text" name="name" required></div>
  <div><label>Email</label><input type="email" name="email" required></div>
  <div><label><?=$t('auth.password')?></label><input type="password" name="password" required></div>
  <div><button type="submit"><?=$t('auth.register')?></button></div>
</form>
