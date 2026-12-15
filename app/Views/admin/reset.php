<?php /** @var bool $valid @var string $token @var string $error */ ?>
<h1 class="auth-title"><?= icon('lock') ?> Set a new password</h1>
<?php if (!$valid): ?>
  <div class="alert alert-error"><?= icon('alert') ?><span>This reset link is invalid or has expired.</span></div>
  <a class="btn btn-outline btn-block" href="<?= e(url('admin/forgot-password')) ?>">Request a new link</a>
<?php else: ?>
  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
  <form method="post" action="<?= e(url('admin/reset-password')) ?>" class="stack">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="field">
      <label for="password">New password <small class="muted">at least 8 characters</small></label>
      <input id="password" name="password" type="password" minlength="8" required autocomplete="new-password" autofocus>
    </div>
    <div class="field">
      <label for="password_confirm">Repeat new password</label>
      <input id="password_confirm" name="password_confirm" type="password" minlength="8" required autocomplete="new-password">
    </div>
    <button class="btn btn-primary btn-block" type="submit">Save password</button>
  </form>
<?php endif; ?>
