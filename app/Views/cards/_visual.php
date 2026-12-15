<?php
/**
 * The standard Technofra digital card: a tall, phone-style profile card.
 * Used by the live card page, the success screen, the form preview and the admin card view.
 *
 * @var array  $c       card data (DB row or form input)
 * @var bool   $bind    add data-bind hooks for the live preview (no links)
 * @var string $actions optional HTML placed under the contact rows (quick action buttons)
 * @var string $slot    optional HTML placed at the bottom of the card (about, services, buttons)
 */
$bind = $bind ?? false;
$actions = $actions ?? '';
$slot = $slot ?? '';
$b = fn(string $k): string => $bind ? ' data-bind="' . $k . '"' : '';
$addr = trim(($c['address'] ?? '') . (!empty($c['city']) ? ', ' . $c['city'] : '') . (!empty($c['pincode']) ? ' – ' . $c['pincode'] : ''), ', ');
$photo = !empty($c['photo']) ? url($c['photo']) : '';
$logo = !empty($c['logo']) ? url($c['logo']) : '';
$mobile = (string)($c['mobile'] ?? '');
$mobileText = $mobile !== '' && ctype_digit($mobile) ? format_mobile($mobile) : $mobile;
$website = (string)($c['website'] ?? '');

// On a real card each contact line is a link; in the preview it is plain text.
// [icon, label, value, link, opens in new tab, placeholder shown in the preview while empty]
$links = !$bind;
$rows = [
    'mobile'  => ['phone', 'Mobile', $mobileText, $links && $mobile !== '' ? 'tel:+91' . $mobile : null, false, 'Your mobile number'],
    'email'   => ['mail', 'Email', (string)($c['email'] ?? ''), $links && !empty($c['email']) ? 'mailto:' . $c['email'] : null, false, 'Your email address'],
    'website' => ['globe', 'Website', short_url($website), $links && $website !== '' ? $website : null, true, 'Your website'],
    'address' => ['pin', 'Address', $addr, $links && $addr !== '' ? maps_directions_url($c['maps_link'] ?? '', $addr . (!empty($c['state']) ? ', ' . $c['state'] : '')) : null, true, 'Your business address'],
];
// No photo: leave the initials empty so CSS shows a generic person icon instead of a letter.
$ini = '';
?>
<div class="dcard">
  <!-- Cover: building photo; logo, business name and category on the right -->
  <div class="dcard-cover">
    <div class="dcard-brand">
      <img class="dcard-logo" src="<?= e($logo) ?>" alt=""<?= $b('logo') ?> <?= $logo ? '' : 'hidden' ?>>
      <div class="dcard-brand-name"<?= $b('brand') ?>><?= e(($c['business_name'] ?? '') ?: 'Business name') ?></div>
      <div class="dcard-tagline"<?= $b('category') ?>><?= e($c['category_name'] ?? '') ?></div>
    </div>
  </div>

  <div class="dcard-photo">
    <img src="<?= e($photo) ?>" alt=""<?= $b('photo') ?> <?= $photo ? '' : 'hidden' ?>>
    <span class="dcard-initials"<?= $b('initials') ?> <?= $photo ? 'hidden' : '' ?>><?= e($ini) ?></span>
  </div>

  <div class="dcard-id">
    <div class="dcard-name"<?= $b('full_name') ?>><?= e($c['full_name'] ?? 'Your Name') ?></div>
    <div class="dcard-role"<?= $b('designation') ?>><?= e($c['designation'] ?? 'Designation') ?></div>
    <div class="dcard-biz"<?= $b('business_name') ?>><?= e($c['business_name'] ?? 'Business name') ?></div>
  </div>

  <ul class="dcard-lines">
    <?php foreach ($rows as $k => [$ic, $label, $text, $href, $external, $ph]):
      $hide = $text === '' && ($k === 'website' || !$bind); ?>
      <li<?= $b('row-' . $k) ?> <?= $hide ? 'hidden' : '' ?>>
        <?php if ($href): ?><a href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?> aria-label="<?= e($label . ': ' . $text) ?>"><?php else: ?><div><?php endif; ?>
          <i><?= icon($ic) ?></i>
          <span class="dcard-line-val"<?= $b($k) ?><?= $bind ? ' data-ph="' . e($ph) . '"' : '' ?>><?= e($text) ?></span>
        <?php if ($href): ?></a><?php else: ?></div><?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?= $actions ?>

  <?= $slot ?>
</div>
