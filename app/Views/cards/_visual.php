<?php
/**
 * The standard Technofra digital card: a tall, phone-style profile card.
 * Used by the live card page, the success screen, the form preview and the admin card view.
 *
 * @var array  $c       card data (DB row or form input)
 * @var bool   $bind    add data-bind hooks for the live preview (no links)
 * @var string $actions optional HTML placed under the name (quick action buttons)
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
$links = !$bind;
$rows = [
    'mobile'  => ['phone', $mobileText, $links && $mobile !== '' ? 'tel:+91' . $mobile : null, false],
    'email'   => ['mail', (string)($c['email'] ?? ''), $links && !empty($c['email']) ? 'mailto:' . $c['email'] : null, false],
    'website' => ['globe', short_url($website), $links && $website !== '' ? $website : null, true],
    'address' => ['pin', $addr, $links && $addr !== '' ? maps_directions_url($c['maps_link'] ?? '', $addr . (!empty($c['state']) ? ', ' . $c['state'] : '')) : null, true],
];
?>
<div class="dcard">
  <div class="dcard-cover">
    <div class="dcard-brand">
      <img src="<?= e($logo) ?>" alt=""<?= $b('logo') ?> <?= $logo ? '' : 'hidden' ?>>
      <span class="dcard-brand-name"<?= $b('brand') ?> <?= $logo ? 'hidden' : '' ?>><?= e($c['business_name'] ?? 'Business name') ?></span>
    </div>
  </div>

  <div class="dcard-photo">
    <img src="<?= e($photo) ?>" alt=""<?= $b('photo') ?> <?= $photo ? '' : 'hidden' ?>>
    <span class="dcard-initials"<?= $b('initials') ?> <?= $photo ? 'hidden' : '' ?>><?= e(initials($c['full_name'] ?? '?')) ?></span>
  </div>

  <div class="dcard-id">
    <div class="dcard-name"<?= $b('full_name') ?>><?= e($c['full_name'] ?? 'Your Name') ?></div>
    <div class="dcard-role"<?= $b('designation') ?>><?= e($c['designation'] ?? 'Designation') ?></div>
    <div class="dcard-biz"<?= $b('business_name') ?>><?= e($c['business_name'] ?? 'Business name') ?></div>
  </div>

  <?= $actions ?>

  <ul class="dcard-lines">
    <?php foreach ($rows as $k => [$ic, $text, $href, $external]):
      $hide = $text === '' && ($k === 'website' || !$bind); ?>
      <li<?= $b('row-' . $k) ?> <?= $hide ? 'hidden' : '' ?>>
        <?php if ($href): ?><a href="<?= e($href) ?>"<?= $external ? ' target="_blank" rel="noopener"' : '' ?>><?php else: ?><div><?php endif; ?>
          <i><?= icon($ic) ?></i><span<?= $b($k) ?>><?= e($text) ?></span>
          <?php if ($href): ?><?= icon('arrow-right', 'dcard-go') ?><?php endif; ?>
        <?php if ($href): ?></a><?php else: ?></div><?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?= $slot ?>
</div>
