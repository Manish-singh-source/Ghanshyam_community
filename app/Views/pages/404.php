<?php partial('partials/page_head', ['heading' => 'Page not found']); ?>
<div class="container">
  <div class="glass status-card">
    <div class="status-icon"><?= icon('search') ?></div>
    <p>This page does not exist, or the card or listing is no longer available.</p>
    <div class="btn-row center">
      <a class="btn btn-outline" href="<?= e(url('directory')) ?>">Search businesses</a>
      <a class="btn btn-primary" href="<?= e(url('')) ?>">Back to home</a>
    </div>
  </div>
</div>
