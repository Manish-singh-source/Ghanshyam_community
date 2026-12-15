<?php
/** @var array $card */
$services = list_json($card['services']);
$link = abs_url('card/' . $card['slug']);
$address = $card['address'] . ', ' . $card['city'] . ', ' . $card['state'] . ' – ' . $card['pincode'];
$wa = $card['whatsapp'] ?: $card['mobile'];
$socials = array_filter(social_fields(), fn($k) => !empty($card[$k]), ARRAY_FILTER_USE_KEY);

// Quick actions under the contact rows: four outlined boxes
ob_start(); ?>
<div class="dcard-actions">
  <a class="dcard-act" href="tel:+91<?= e($card['mobile']) ?>"><?= icon('phone') ?><span>Call</span></a>
  <a class="dcard-act" href="<?= e(url('card/' . $card['slug'] . '/vcard')) ?>"><?= icon('user-plus') ?><span>Save Contact</span></a>
  <button class="dcard-act" type="button" data-share="<?= e($link) ?>" data-share-title="<?= e($card['full_name'] . ' — ' . $card['business_name']) ?>"><?= icon('share') ?><span>Share</span></button>
  <a class="dcard-act" href="<?= e(maps_directions_url($card['maps_link'], $address)) ?>" target="_blank" rel="noopener"><?= icon('send') ?><span>Directions</span></a>
</div>
<?php $actions = ob_get_clean();

// About, services, socials and the QR button at the bottom of the card
ob_start(); ?>
<?php if ($card['about']): ?>
  <section class="dcard-sec">
    <h2>About</h2>
    <p><?= nl2br(e($card['about'])) ?></p>
  </section>
<?php endif; ?>
<?php if ($services): ?>
  <section class="dcard-sec">
    <h2>Services</h2>
    <ul class="dcard-tags"><?php foreach ($services as $s): ?><li><?= e($s) ?></li><?php endforeach; ?></ul>
  </section>
<?php endif; ?>
<section class="dcard-connect">
  <h2>Connect with me</h2>
  <div class="dcard-socials" aria-label="Social links">
    <a href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp"><?= icon('whatsapp') ?></a>
    <?php foreach ($socials as $k => [$label, $ic]): ?>
      <a href="<?= e($card[$k]) ?>" target="_blank" rel="noopener nofollow" aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><?= icon($ic) ?></a>
    <?php endforeach; ?>
  </div>
</section>
<a class="dcard-qr" href="<?= e(url('card/' . $card['slug'] . '/qr')) ?>" target="_blank" rel="noopener" aria-label="Show QR code" title="QR code"><?= icon('qr') ?></a>
<?php $slot = ob_get_clean(); ?>

<section class="page-head container">
  <h1>Business <span class="hl">Digital Card</span></h1>
  <p class="lead">The live digital business card of a member of <?= e(setting('site_name', 'Ghanshyam Enclave')) ?> <?= e(setting('hero_eyebrow', 'Commercial Community Society')) ?>.</p>
</section>

<div class="container">
  <?php if ($card['status'] !== 'Live'): ?>
    <div class="alert alert-error"><?= icon('lock') ?><span>This card is <b>suspended</b>. Only admins can see this page.</span></div>
  <?php endif; ?>
  <article class="card-page">
    <?php partial('cards/_visual', ['c' => $card, 'actions' => $actions, 'slot' => $slot]); ?>
  </article>
</div>
