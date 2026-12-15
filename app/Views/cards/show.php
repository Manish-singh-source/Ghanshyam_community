<?php
/** @var array $card */
$services = list_json($card['services']);
$link = abs_url('card/' . $card['slug']);
$address = $card['address'] . ', ' . $card['city'] . ', ' . $card['state'] . ' – ' . $card['pincode'];
$wa = $card['whatsapp'] ?: $card['mobile'];
$socials = array_filter(social_fields(), fn($k) => !empty($card[$k]), ARRAY_FILTER_USE_KEY);

// Quick actions under the name
ob_start(); ?>
<div class="dcard-actions">
  <a class="dcard-act" href="tel:+91<?= e($card['mobile']) ?>"><?= icon('phone') ?><span>Call</span></a>
  <a class="dcard-act" href="https://wa.me/91<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('whatsapp') ?><span>WhatsApp</span></a>
  <a class="dcard-act" href="mailto:<?= e($card['email']) ?>"><?= icon('mail') ?><span>Email</span></a>
  <a class="dcard-act" href="<?= e(maps_directions_url($card['maps_link'], $address)) ?>" target="_blank" rel="noopener"><?= icon('pin') ?><span>Directions</span></a>
</div>
<?php $actions = ob_get_clean();

// About, services, socials and the main buttons at the bottom of the card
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
<?php if ($socials): ?>
  <div class="socials" aria-label="Social links">
    <?php foreach ($socials as $k => [$label, $ic]): ?>
      <a href="<?= e($card[$k]) ?>" target="_blank" rel="noopener nofollow" aria-label="<?= e($label) ?>" title="<?= e($label) ?>"><?= icon($ic) ?></a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<div class="dcard-cta">
  <a class="btn btn-primary" href="<?= e(url('card/' . $card['slug'] . '/vcard')) ?>"><?= icon('user-plus') ?> Save Contact</a>
  <button class="btn btn-outline" type="button" data-share="<?= e($link) ?>" data-share-title="<?= e($card['full_name'] . ' — ' . $card['business_name']) ?>"><?= icon('share') ?> Share</button>
</div>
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
