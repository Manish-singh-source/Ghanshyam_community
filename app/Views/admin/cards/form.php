<?php /** @var array $card @var ?array $existing @var array $errors @var array $categories */ ?>
<div class="admin-head">
  <div>
    <a class="back-link" href="<?= e(url($existing ? 'admin/cards/' . $existing['id'] : 'admin/cards')) ?>"><?= icon('arrow-left') ?> Back</a>
    <h1><?= $existing ? 'Edit card — ' . e($existing['full_name']) : 'Create digital card' ?></h1>
    <?php if ($existing): ?><p class="muted">Changing the card link also changes its QR code. Old links will stop working.</p><?php endif; ?>
  </div>
</div>
<form method="post" enctype="multipart/form-data" novalidate class="admin-form">
  <?= csrf_field() ?>
  <?php if ($errors): ?><div class="alert alert-error" role="alert" tabindex="-1" data-focus><?= icon('alert') ?><span>Please check the highlighted fields.</span></div><?php endif; ?>
  <?php partial('cards/_fields', ['card' => $card, 'errors' => $errors, 'categories' => $categories, 'isAdmin' => true, 'existingId' => $existing['id'] ?? null, 'existing' => $existing]); ?>
  <div class="form-actions">
    <button class="btn btn-primary" type="submit"><?= icon('check') ?> <?= $existing ? 'Save changes' : 'Create card' ?></button>
    <a class="btn btn-outline" href="<?= e(url($existing ? 'admin/cards/' . $existing['id'] : 'admin/cards')) ?>">Cancel</a>
  </div>
</form>
