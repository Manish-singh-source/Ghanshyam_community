<?php /** @var array $card @var array $errors @var array $categories */ ?>
<section class="page-head container">
  <a class="back-link" href="<?= e(url('')) ?>"><?= icon('arrow-left') ?> Back to home</a>
  <h1>Create your digital <br><span class="hl">business card.</span></h1>
  <span class="title-bar" aria-hidden="true"></span>
</section>

<div class="container">
  <?php partial('cards/_form', ['card' => $card, 'errors' => $errors, 'categories' => $categories]); ?>
</div>
