<?php partial('partials/page_head', ['heading' => $heading]); ?>
<div class="container">
  <article class="glass panel prose">
    <a class="btn btn-outline btn-sm pill-back" href="<?= e(url('')) ?>"><?= icon('chevron-left') ?> Back to home</a>
    <?= $body !== '' ? simple_format($body) : '<p>This page will be updated soon.</p>' ?>
  </article>
</div>
