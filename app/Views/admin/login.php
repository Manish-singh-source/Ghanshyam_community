<?php /** @var string $error @var string $email */ ?>
<h1 class="auth-title"><?= icon('lock') ?> Admin login</h1>
<p class="muted">For the Technofra team only.</p>
<?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
<form method="post" action="<?= e(url('admin/login')) ?>" class="stack">
  <?= csrf_field() ?>
  <div class="field">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" required autocomplete="username" value="<?= e($email) ?>" autofocus>
  </div>
  <div class="field">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" required autocomplete="current-password">
  </div>
  <button class="btn btn-primary btn-block" type="submit">Log in</button>
  <a class="center small-link" href="<?= e(url('admin/forgot-password')) ?>">Forgot password?</a>
</form>
