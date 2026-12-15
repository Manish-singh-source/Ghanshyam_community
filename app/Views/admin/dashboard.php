<?php /** @var array $stats @var array $pending @var array $cards */ ?>
<div class="admin-head">
  <div>
    <h1>Dashboard</h1>
    <p class="muted">What needs your attention today.</p>
  </div>
</div>

<div class="stat-grid">
  <a class="stat<?= $stats['pending'] ? ' stat-warn' : '' ?>" href="<?= e(url('admin/listings?status=Pending')) ?>">
    <span class="stat-label"><?= icon('layers') ?> Pending reviews</span>
    <strong><?= number_format($stats['pending']) ?></strong>
  </a>
  <a class="stat" href="<?= e(url('admin/listings?status=Live')) ?>">
    <span class="stat-label"><?= icon('store') ?> Live listings</span>
    <strong><?= number_format($stats['live']) ?></strong>
  </a>
  <a class="stat" href="<?= e(url('admin/cards')) ?>">
    <span class="stat-label"><?= icon('card') ?> Digital cards</span>
    <strong><?= number_format($stats['cards']) ?></strong>
  </a>
  <a class="stat" href="<?= e(url('admin/cards?request=open')) ?>">
    <span class="stat-label"><?= icon('check') ?> Requests to follow up</span>
    <strong><?= number_format($stats['requests_open']) ?></strong>
  </a>
</div>

<div class="two-col">
  <section class="box">
    <h3><?= icon('layers') ?> Waiting for review</h3>
    <?php if (!$pending): ?>
      <p class="muted">No listings are waiting.</p>
    <?php else: ?>
      <ul class="list">
        <?php foreach ($pending as $p): ?>
          <li>
            <a href="<?= e(url('admin/listings/' . $p['id'])) ?>"><strong><?= e($p['business_name']) ?></strong></a>
            <span class="muted"><?= e($p['city']) ?> · <?= e(fmt_date($p['submitted_at'], 'd M')) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
  <section class="box">
    <h3><?= icon('card') ?> Latest digital cards</h3>
    <?php if (!$cards): ?>
      <p class="muted">No cards yet.</p>
    <?php else: ?>
      <ul class="list">
        <?php foreach ($cards as $c): ?>
          <li>
            <a href="<?= e(url('admin/cards/' . $c['id'])) ?>"><strong><?= e($c['full_name']) ?></strong></a>
            <span class="muted"><?= e($c['business_name']) ?> · <?= e(fmt_date($c['created_at'], 'd M')) ?></span>
            <?php if ($c['wants_physical_card']): ?><span class="badge badge-info">Physical card</span><?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>
</div>
