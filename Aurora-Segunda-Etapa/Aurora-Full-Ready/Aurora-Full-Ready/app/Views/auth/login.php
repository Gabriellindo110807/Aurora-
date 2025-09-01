<h1><?=$t('auth.login')?></h1>
<?php if (!empty($error)): ?>
  <p style="color:red"><?=$t('auth.invalid')?></p>
<?php endif; ?>
<form method="post" action="/auth/login">
  <div><label>Email</label><input type="email" name="email" required></div>
  <div><label><?=$t('auth.password')?></label><input type="password" name="password" required></div>
  <div><button type="submit"><?=$t('auth.login')?></button></div>
</form>
