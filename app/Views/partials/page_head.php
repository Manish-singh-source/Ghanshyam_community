<?php
/**
 * Inner page title block.
 * @var string $heading  plain text; last word gets the cyan highlight
 * @var string|null $sub
 */
?>
<section class="page-head container">
  <h1><?= highlight_last($heading) ?></h1>
  <?php if (!empty($sub)): ?><p class="lead"><?= e($sub) ?></p><?php endif; ?>
</section>
