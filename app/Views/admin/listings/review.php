<?php
/** @var ?array $biz @var ?array $photos @var array $hours @var array $ids @var int|false $pos @var ?array $ownerCard @var array $logs */
$isPending = $biz && $biz['status'] === 'Pending';
?>
<div class="admin-head">
  <div>
    <h1><?= $isPending ? 'Review listing' : 'Listing details' ?></h1>
    <p class="muted"><?= $isPending ? 'Check the details, then approve or reject.' : 'Status: ' . e($biz['status'] === 'Live' ? 'Approved' : $biz['status']) ?></p>
  </div>
  <?php if ($ids && $pos !== false): ?>
    <div class="queue-nav">
      <span><?= $pos + 1 ?> of <?= count($ids) ?> pending</span>
      <?php $prev = $ids[$pos - 1] ?? null; $next = $ids[$pos + 1] ?? null; ?>
      <a class="btn-icon<?= $prev ? '' : ' disabled' ?>" <?= $prev ? 'href="' . e(url('admin/listings/' . $prev)) . '"' : 'aria-disabled="true"' ?> aria-label="Previous"><?= icon('chevron-left') ?></a>
      <a class="btn-icon<?= $next ? '' : ' disabled' ?>" <?= $next ? 'href="' . e(url('admin/listings/' . $next)) . '"' : 'aria-disabled="true"' ?> aria-label="Next"><?= icon('chevron-right') ?></a>
    </div>
  <?php elseif (!$isPending && $ids): ?>
    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/listings?status=Pending')) ?>"><?= icon('layers') ?> <?= count($ids) ?> pending</a>
  <?php endif; ?>
</div>

<?php if (!$biz): ?>
  <div class="empty-sm"><?= icon('check-circle') ?> All caught up — no listings are waiting for review.</div>
<?php else:
  $logo = $photos['logo']['file_path'] ?? null;
  $services = list_json($biz['services']);
  $fromCard = !empty($biz['card_id']) ? q('SELECT id, full_name FROM digital_cards WHERE id = ?', [$biz['card_id']])->fetch() : null;
  $details = [
      ...($fromCard ? [['user', 'Requested from', 'Digital card of <a href="' . e(url('admin/cards/' . $fromCard['id'])) . '">' . e($fromCard['full_name']) . '</a> (ticked “I want to list business details”)']] : []),
      ['briefcase', 'Category', e($biz['category_name'] ?? '—') . ($biz['subcategory_name'] ? ' › ' . e($biz['subcategory_name']) : '')],
      ['user', 'Owner / Contact', e($biz['owner_name'])],
      ['phone', 'Phone', '<a href="tel:+91' . e($biz['mobile']) . '">' . e(format_mobile($biz['mobile'])) . '</a>'],
      ['whatsapp', 'WhatsApp', $biz['whatsapp'] ? e(format_mobile($biz['whatsapp'])) : '—'],
      ['mail', 'Email', '<a href="mailto:' . e($biz['email']) . '">' . e($biz['email']) . '</a>'],
      ['globe', 'Website', $biz['website'] ? '<a href="' . e($biz['website']) . '" target="_blank" rel="noopener">' . e(short_url($biz['website'])) . '</a>' : '—'],
      ['calendar', 'Year started', $biz['year_started'] ? (int)$biz['year_started'] : '—'],
      ['pin', 'Address', e($biz['address'] . ', ' . $biz['city'] . ', ' . $biz['state'] . ' – ' . $biz['pincode']) . ($biz['maps_link'] ? ' · <a href="' . e($biz['maps_link']) . '" target="_blank" rel="noopener">Map</a>' : '')],
      ['file', 'About', nl2br(e($biz['about']))],
      ['layers', 'Services', $services ? e(implode(', ', $services)) : '—'],
      ['shield', 'GST number', $biz['gst_number'] ? e($biz['gst_number']) : '—'],
  ];
?>
<div class="review">
  <section class="review-main">
    <div class="review-title">
      <div class="biz-logo sm"><?php if ($logo): ?><img src="<?= e(url($logo)) ?>" alt=""><?php else: ?><span><?= e(initials($biz['business_name'])) ?></span><?php endif; ?></div>
      <div>
        <h2><?= e($biz['business_name']) ?></h2>
        <p class="muted"><?= icon('pin') ?> <?= e($biz['city']) ?>, <?= e($biz['state']) ?></p>
        <?= status_badge($biz['status'] === 'Pending' ? 'Pending' : $biz['status']) ?>
        <small class="muted">Submitted <?= e(fmt_date($biz['submitted_at'])) ?></small>
      </div>
    </div>

    <h3 class="sub">Business details</h3>
    <dl class="details with-icons">
      <?php foreach ($details as [$ic, $k, $v]): ?><dt><?= icon($ic) ?><?= e($k) ?></dt><dd><?= $v ?></dd><?php endforeach; ?>
    </dl>

    <?php if ($hours): ?>
      <h3 class="sub">Working hours</h3>
      <table class="hours compact"><?php foreach ($hours as [$d, $t]): ?><tr><th><?= e($d) ?></th><td><?= e($t) ?></td></tr><?php endforeach; ?></table>
    <?php endif; ?>

    <?php if (($photos['cover'] ?? null) || $photos['gallery']): ?>
      <h3 class="sub">Photos</h3>
      <div class="thumbs">
        <?php if ($photos['cover']): ?><figure><a href="<?= e(url($photos['cover']['file_path'])) ?>" target="_blank"><img src="<?= e(url($photos['cover']['file_path'])) ?>" alt=""></a><figcaption>Cover</figcaption></figure><?php endif; ?>
        <?php foreach ($photos['gallery'] as $g): ?><figure><a href="<?= e(url($g['file_path'])) ?>" target="_blank"><img src="<?= e(url($g['file_path'])) ?>" alt=""></a><figcaption>Gallery</figcaption></figure><?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($ownerCard): ?>
      <p class="note"><?= icon('card') ?> Owner has a digital card: <a href="<?= e(url('admin/cards/' . $ownerCard['id'])) ?>"><?= e($ownerCard['full_name']) ?></a></p>
    <?php endif; ?>
  </section>

  <aside class="review-side">
    <h3 class="sub">Uploaded proof</h3>
    <?php if ($photos['proof']): $pf = $photos['proof']; $isPdf = str_ends_with($pf['file_path'], '.pdf'); ?>
      <div class="proof">
        <a class="proof-thumb" href="<?= e(url('admin/proof/' . $pf['id'])) ?>" target="_blank">
          <?php if ($isPdf): ?><span><?= icon('file') ?> PDF</span><?php else: ?><img src="<?= e(url('admin/proof/' . $pf['id'])) ?>" alt="Business proof"><?php endif; ?>
        </a>
        <a class="btn btn-outline btn-sm" href="<?= e(url('admin/proof/' . $pf['id'])) ?>" target="_blank">View uploaded proof <?= icon('external') ?></a>
      </div>
      <small class="muted"><?= e($pf['original_name'] ?? '') ?></small>
    <?php else: ?>
      <p class="muted">No proof was uploaded.</p>
    <?php endif; ?>

    <?php if ($biz['status'] === 'Pending' || $biz['status'] === 'Rejected'): ?>
      <div class="decide">
        <?= post_button('admin/listings/' . $biz['id'] . '/approve', 'Approve', 'check', 'btn btn-primary') ?>
        <button class="btn btn-outline" type="submit" form="reject-form"><?= icon('x') ?> Reject</button>
      </div>
      <form id="reject-form" method="post" action="<?= e(url('admin/listings/' . $biz['id'] . '/reject')) ?>" class="stack">
        <?= csrf_field() ?>
        <div class="field">
          <label for="reason">Rejection reason <small class="muted">(required if rejecting)</small></label>
          <textarea id="reason" name="reason" rows="3" maxlength="500" placeholder="e.g. Proof is unclear, information is incomplete, etc."><?= e($biz['status'] === 'Rejected' ? $biz['rejection_reason'] : '') ?></textarea>
        </div>
        <div class="notify">
          <span>Notify by</span>
          <label class="check"><input type="checkbox" name="notify[]" value="email" checked> Email</label>
          <label class="check"><input type="checkbox" name="notify[]" value="sms"> SMS</label>
        </div>
      </form>
      <ul class="info-notes">
        <li><?= icon('info') ?> Owner can correct and resubmit.</li>
        <li><?= icon('info') ?> Approved listings appear in Search.</li>
      </ul>
      <?php if ($biz['status'] === 'Rejected' && $biz['rejection_reason']): ?>
        <p class="note warn"><?= icon('alert') ?> Rejected: <?= e($biz['rejection_reason']) ?></p>
      <?php endif; ?>
    <?php else: ?>
      <div class="decide">
        <?php if ($biz['status'] === 'Live'): ?>
          <?= post_button('admin/listings/' . $biz['id'] . '/suspend', 'Suspend', 'pause', 'btn btn-outline', 'Suspend this listing? It will be hidden from Search.') ?>
        <?php else: ?>
          <?= post_button('admin/listings/' . $biz['id'] . '/reactivate', 'Make live again', 'play', 'btn btn-primary') ?>
        <?php endif; ?>
      </div>
      <?php if ($biz['approved_at']): ?><p class="muted">Approved by <?= e($biz['approved_by_name'] ?? '—') ?> on <?= e(fmt_date($biz['approved_at'])) ?></p><?php endif; ?>
    <?php endif; ?>

    <div class="btn-row side-links">
      <a class="btn btn-outline btn-sm" href="<?= e(url('business/' . $biz['slug'])) ?>" target="_blank"><?= icon('eye') ?> Preview page</a>
      <a class="btn btn-outline btn-sm" href="<?= e(url('admin/listings/' . $biz['id'] . '/edit')) ?>"><?= icon('edit') ?> Edit</a>
      <?= post_button('admin/listings/' . $biz['id'] . '/delete', 'Delete', 'trash', 'btn btn-danger btn-sm', 'Delete this listing and all its photos permanently?') ?>
    </div>

    <?php if ($logs): ?>
      <h3 class="sub">History</h3>
      <ul class="list small"><?php foreach ($logs as $l): ?><li><b><?= e($l['admin_name']) ?></b> <?= e(str_replace('_', ' ', $l['action'])) ?><?= $l['action'] === 'reject' ? ': ' . e(preg_replace('/^.*? — /', '', $l['details'])) : '' ?> <span class="muted">· <?= e(fmt_date($l['created_at'])) ?></span></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </aside>
</div>
<?php endif; ?>
