<?php /** @var bool $sent */ ?>
<h1 class="auth-title"><?= icon('lock') ?> Reset password</h1>
<?php if ($sent): ?>
  <div class="alert alert-success"><?= icon('check-circle') ?><span>If this email belongs to an admin, a reset link has been sent. It works for 1 hour.</span></div>
  <a class="btn btn-outline btn-block" href="<?= e(url('admin/login')) ?>">Back to login</a>
<?php else: ?>
  <p class="muted">Enter your admin email and we will send you a link to set a new password.</p>
  <form method="post" action="<?= e(url('admin/forgot-password')) ?>" class="stack">
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" required autocomplete="username" autofocus>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Send reset link</button>
    <a class="center small-link" href="<?= e(url('admin/login')) ?>">Back to login</a>
  </form>
<?php endif; ?>
