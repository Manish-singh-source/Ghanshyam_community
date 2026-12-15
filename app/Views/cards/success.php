<?php
/** @var array $card */
$link = abs_url('card/' . $card['slug']);
$waText = 'Here is my digital business card: ' . $link;
?>
<section class="page-head container">
  <h1>Your digital card is <span class="hl">live</span></h1>
  <p class="lead">Your business digital card has been created successfully and is now publicly accessible.</p>
</section>

<div class="container">
  <div class="glass success-card">
    <?php partial('cards/_visual', ['c' => $card]); ?>

    <div class="link-pill">
      <?= icon('link') ?>
      <a href="<?= e($link) ?>" target="_blank" rel="noopener" data-copy-source><?= e(display_url('card/' . $card['slug'])) ?></a>
    </div>

    <div class="share-row">
      <button type="button" class="btn btn-primary" data-copy="<?= e($link) ?>"><?= icon('copy') ?> Copy link</button>
      <a class="btn btn-primary" href="<?= e(url('card/' . $card['slug'] . '/qr?download=1')) ?>" download><?= icon('qr') ?> Download QR</a>
      <a class="btn btn-primary" href="https://wa.me/?text=<?= e(rawurlencode($waText)) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?> Share on WhatsApp</a>
    </div>

    <div class="qr-inline">
      <img src="<?= e(url('card/' . $card['slug'] . '/qr')) ?>" width="132" height="132" alt="QR code for your card link">
      <p>Scan to open your card. Print it on brochures, your shop counter or your email signature.</p>
    </div>

    <hr>
    <div class="choices" data-choices data-slug="<?= e($card['slug']) ?>">
      <label class="check check-lg"><input type="checkbox" data-choice="physical"<?= checked($card['wants_physical_card']) ?>> Physical card</label>
      <label class="check check-lg"><input type="checkbox" data-choice="listing"<?= checked($card['wants_listing']) ?>> I want to list business details <small class="muted">(our team reviews it before it appears in Search)</small></label>
      <p class="muted center"><em data-choice-status><?= e($listingNote ?? 'Your choices are saved automatically.') ?></em></p>
    </div>
  </div>
</div>
