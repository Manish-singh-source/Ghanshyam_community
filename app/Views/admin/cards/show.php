<?php /** @var array $card @var array $logs */
$services = list_json($card['services']);
$rows = [
    'Designation' => e($card['designation']),
    'Category' => e($card['category_name'] ?? '—'),
    'Mobile' => '<a href="tel:+91' . e($card['mobile']) . '">' . e(format_mobile($card['mobile'])) . '</a>',
    'WhatsApp' => $card['whatsapp'] ? '<a href="https://wa.me/91' . e($card['whatsapp']) . '" target="_blank">' . e(format_mobile($card['whatsapp'])) . '</a>' : '—',
    'Email' => '<a href="mailto:' . e($card['email']) . '">' . e($card['email']) . '</a>',
    'Website' => $card['website'] ? '<a href="' . e($card['website']) . '" target="_blank" rel="noopener">' . e(short_url($card['website'])) . '</a>' : '—',
    'Address' => e($card['address'] . ', ' . $card['city'] . ', ' . $card['state'] . ' – ' . $card['pincode']),
    'Google Maps' => $card['maps_link'] ? '<a href="' . e($card['maps_link']) . '" target="_blank" rel="noopener">Open link</a>' : '—',
    'About' => $card['about'] ? nl2br(e($card['about'])) : '—',
    'Services' => $services ? e(implode(', ', $services)) : '—',
];
foreach (social_fields() as $k => [$label]) if ($card[$k]) $rows[$label] = '<a href="' . e($card[$k]) . '" target="_blank" rel="noopener">' . e(short_url($card[$k])) . '</a>';
$rows['Consent given'] = $card['consent_at'] ? e(fmt_date($card['consent_at'])) : 'Created by admin';
$rows['Created'] = e(fmt_date($card['created_at'])) . ($card['ip'] ? ' <small class="muted">from ' . e($card['ip']) . '</small>' : '');
if ($card['updated_at']) $rows['Last updated'] = e(fmt_date($card['updated_at']));
?>
<div class="admin-head">
  <div>
    <a class="back-link" href="<?= e(url('admin/cards')) ?>"><?= icon('arrow-left') ?> All cards</a>
    <h1><?= e($card['full_name']) ?> <?= status_badge($card['status']) ?></h1>
    <p class="muted"><?= e($card['business_name']) ?></p>
  </div>
  <div class="btn-row">
    <a class="btn btn-outline btn-sm" href="<?= e(url('card/' . $card['slug'])) ?>" target="_blank"><?= icon('external') ?> Public card</a>
    <a class="btn btn-primary btn-sm" href="<?= e(url('admin/cards/' . $card['id'] . '/edit')) ?>"><?= icon('edit') ?> Edit</a>
    <?= post_button('admin/cards/' . $card['id'] . '/status', $card['status'] === 'Live' ? 'Suspend' : 'Make live', $card['status'] === 'Live' ? 'pause' : 'play', 'btn btn-outline btn-sm', $card['status'] === 'Live' ? 'Suspend this card? Its public page will be hidden.' : null) ?>
    <?= post_button('admin/cards/' . $card['id'] . '/delete', 'Delete', 'trash', 'btn btn-danger btn-sm', 'Delete this card permanently? This cannot be undone.') ?>
  </div>
</div>

<div class="two-col wide-left">
  <div>
    <?php partial('cards/_visual', ['c' => $card]); ?>
    <dl class="details">
      <?php foreach ($rows as $k => $v): ?><dt><?= e($k) ?></dt><dd><?= $v ?></dd><?php endforeach; ?>
    </dl>
  </div>
  <aside class="stack">
    <section class="box">
      <h3><?= icon('link') ?> Card link & QR</h3>
      <p><a href="<?= e(abs_url('card/' . $card['slug'])) ?>" target="_blank"><?= e(display_url('card/' . $card['slug'])) ?></a></p>
      <img class="qr" src="<?= e(url('card/' . $card['slug'] . '/qr')) ?>" width="160" height="160" alt="QR code">
      <div class="btn-row">
        <button class="btn btn-outline btn-sm" type="button" data-copy="<?= e(abs_url('card/' . $card['slug'])) ?>"><?= icon('copy') ?> Copy link</button>
        <a class="btn btn-outline btn-sm" href="<?= e(url('card/' . $card['slug'] . '/qr?download=1')) ?>"><?= icon('download') ?> QR</a>
      </div>
    </section>
    <section class="box">
      <h3><?= icon('check') ?> Checkbox requests</h3>
      <p>Physical card: <b><?= $card['wants_physical_card'] ? 'Yes' : 'No' ?></b><br>List business details: <b><?= $card['wants_listing'] ? 'Yes' : 'No' ?></b>
      <?php if (!empty($listing)): ?><br>Listing: <a href="<?= e(url('admin/listings/' . $listing['id'])) ?>"><b><?= e($listing['status']) ?></b></a><?php endif; ?></p>
      <?php if ($card['wants_physical_card'] || $card['wants_listing']): ?>
        <p class="muted"><?= $card['followed_up'] ? 'Followed up on ' . e(fmt_date($card['followed_up_at'])) : 'Not followed up yet' ?></p>
        <?= post_button('admin/requests/' . $card['id'] . '/follow', $card['followed_up'] ? 'Mark as not followed up' : 'Mark followed up', 'check', $card['followed_up'] ? 'btn btn-outline btn-sm' : 'btn btn-primary btn-sm') ?>
      <?php endif; ?>
    </section>
    <?php if ($logs): ?>
      <section class="box">
        <h3><?= icon('activity') ?> History</h3>
        <ul class="list small"><?php foreach ($logs as $l): ?><li><b><?= e($l['admin_name']) ?></b> <?= e(str_replace('_', ' ', $l['action'])) ?> <span class="muted">· <?= e(fmt_date($l['created_at'])) ?></span></li><?php endforeach; ?></ul>
      </section>
    <?php endif; ?>
  </aside>
</div>
