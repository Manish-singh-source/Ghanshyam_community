<?php /** @var array $biz @var array $existing @var array $photos @var array $media @var array $errors */ ?>
<div class="admin-head">
  <div>
    <a class="back-link" href="<?= e(url('admin/listings/' . $existing['id'])) ?>"><?= icon('arrow-left') ?> Back to listing</a>
    <h1>Edit listing — <?= e($existing['business_name']) ?></h1>
    <p class="muted">Status stays <?= status_badge($existing['status']) ?>. Use the listing page to approve, reject or suspend.</p>
  </div>
</div>
<form method="post" enctype="multipart/form-data" novalidate class="admin-form">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-error" role="alert" tabindex="-1" data-focus><?= icon('alert') ?><span>Please check the highlighted fields.</span></div><?php endif; ?>
  <?php partial('businesses/_fields', ['biz' => $biz, 'errors' => $errors, 'photos' => $photos, 'media' => $media, 'categories' => $categories, 'subs' => $subs, 'isAdmin' => true]); ?>
  <div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= icon('check') ?> Save changes</button>
    <a class="btn btn-outline" href="<?= e(url('admin/listings/' . $existing['id'])) ?>">Cancel</a>
  </div>
</form>
