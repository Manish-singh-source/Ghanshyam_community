<?php /** @var array $rows @var array $pager @var string $status @var string $search @var array $counts */
$qs = http_build_query(array_filter(['status' => $status, 'q' => $search]));
?>
<div class="admin-head">
  <div>
    <h1><?= $status ? e($status === 'Live' ? 'Approved' : $status) . ' listings' : 'Business listings' ?></h1>
    <p class="muted">Pending listings are shown first.</p>
  </div>
  <div class="btn-row">
    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/listings/export' . ($qs ? '?' . $qs : ''))) ?>"><?= icon('download') ?> Export CSV</a>
  </div>
</div>

<nav class="tabs" aria-label="Status">
  <a class="tab<?= $status === '' ? ' active' : '' ?>" href="<?= e(url('admin/listings' . ($search ? '?q=' . rawurlencode($search) : ''))) ?>">All <em><?= array_sum($counts) ?></em></a>
  <?php foreach ($counts as $st => $n): ?>
    <a class="tab<?= $status === $st ? ' active' : '' ?>" href="<?= e(url('admin/listings?status=' . $st . ($search ? '&q=' . rawurlencode($search) : ''))) ?>"><?= e($st === 'Live' ? 'Approved' : $st) ?> <em><?= $n ?></em></a>
  <?php endforeach; ?>
</nav>

<form class="filter-bar" method="get" action="<?= e(url('admin/listings')) ?>">
  <?php if ($status): ?><input type="hidden" name="status" value="<?= e($status) ?>"><?php endif; ?>
  <label class="search-input"><?= icon('search') ?><span class="sr-only">Search</span>
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by business, owner, email, mobile, city…">
  </label>
  <button class="btn btn-primary" type="submit">Search</button>
</form>

<?php if (!$rows): ?>
  <div class="empty-sm">No listings found.</div>
<?php else: ?>
<div class="table-wrap">
  <table class="table">
    <thead><tr><th>Business</th><th>Owner</th><th>Category</th><th>City</th><th>Status</th><th>Submitted</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $b): ?>
      <tr>
        <td><a href="<?= e(url('admin/listings/' . $b['id'])) ?>"><strong><?= e($b['business_name']) ?></strong></a></td>
        <td><?= e($b['owner_name']) ?><br><small class="muted"><?= e(format_mobile($b['mobile'])) ?></small></td>
        <td><?= e($b['category_name'] ?? '—') ?></td>
        <td><?= e($b['city']) ?></td>
        <td><?= status_badge($b['status']) ?></td>
        <td><small><?= e(fmt_date($b['submitted_at'], 'd M Y')) ?></small></td>
        <td class="actions">
          <a class="btn btn-sm <?= $b['status'] === 'Pending' ? 'btn-primary' : 'btn-outline' ?>" href="<?= e(url('admin/listings/' . $b['id'])) ?>"><?= $b['status'] === 'Pending' ? 'Review' : 'View' ?></a>
          <a class="btn-icon" href="<?= e(url('admin/listings/' . $b['id'] . '/edit')) ?>" title="Edit" aria-label="Edit"><?= icon('edit') ?></a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= pager_html($pager) ?>
<?php endif; ?>
