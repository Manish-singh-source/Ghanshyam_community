<?php /** @var array $rows @var array $pager @var string $search @var string $status @var string $request @var array $listings */
$qs = http_build_query(array_filter(['q' => $search, 'status' => $status, 'request' => $request]));
?>
<div class="admin-head">
  <div>
    <h1>Digital cards</h1>
    <p class="muted"><?= number_format($pager['total']) ?> card<?= $pager['total'] === 1 ? '' : 's' ?></p>
  </div>
  <div class="btn-row">
    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/cards/export' . ($qs ? '?' . $qs : ''))) ?>"><?= icon('download') ?> Export CSV</a>
    <a class="btn btn-primary btn-sm" href="<?= e(url('admin/cards/new')) ?>"><?= icon('plus') ?> Create Digital Card</a>
  </div>
</div>

<form class="filter-bar" method="get" action="<?= e(url('admin/cards')) ?>">
  <label class="search-input"><?= icon('search') ?><span class="sr-only">Search</span>
    <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search by name, business, email, mobile, city…">
  </label>
  <select name="status" aria-label="Status">
    <option value="">All statuses</option>
    <option<?= selected($status, 'Live') ?>>Live</option>
    <option<?= selected($status, 'Suspended') ?>>Suspended</option>
  </select>
  <select name="request" aria-label="Requests">
    <option value="">All requests</option>
    <option value="open"<?= selected($request, 'open') ?>>To follow up</option>
    <option value="physical"<?= selected($request, 'physical') ?>>Physical card</option>
    <option value="listing"<?= selected($request, 'listing') ?>>List business details</option>
  </select>
  <button class="btn btn-primary" type="submit">Search</button>
</form>

<?php if (!$rows): ?>
  <div class="empty-sm">No cards found.</div>
<?php else: ?>
<div class="table-wrap">
  <table class="table">
    <thead><tr><th>Name</th><th>Business</th><th>Card status</th><th>Physical card</th><th>List business details</th><th>Follow-up</th><th>Created</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $c): ?>
      <tr>
        <td><a href="<?= e(url('admin/cards/' . $c['id'])) ?>"><strong><?= e($c['full_name']) ?></strong></a><br><small class="muted"><?= e(format_mobile($c['mobile'])) ?></small></td>
        <td><?= e($c['business_name']) ?><br><small class="muted"><?= e($c['category_name'] ?? '') ?> · <?= e($c['city']) ?></small></td>
        <td><?= status_badge($c['status']) ?></td>
        <td><?= $c['wants_physical_card'] ? '<b>Yes</b>' : 'No' ?></td>
        <td><?= $c['wants_listing'] ? '<b>Yes</b>' : 'No' ?>
          <?php if ($l = $listings[$c['id']] ?? null): ?><br><a href="<?= e(url('admin/listings/' . $l['id'])) ?>"><small>Listing: <?= e($l['status'] === 'Live' ? 'Approved' : $l['status']) ?></small></a><?php endif; ?></td>
        <td>
          <?php if ($c['wants_physical_card'] || $c['wants_listing']): ?>
            <?= post_button('admin/requests/' . $c['id'] . '/follow', $c['followed_up'] ? 'Done' : 'Follow up', $c['followed_up'] ? 'check' : '', $c['followed_up'] ? 'btn btn-outline btn-sm' : 'btn btn-primary btn-sm') ?>
          <?php else: ?><span class="muted">—</span><?php endif; ?>
        </td>
        <td><small><?= e(fmt_date($c['created_at'], 'd M Y')) ?></small></td>
        <td class="actions">
          <a class="btn-icon" href="<?= e(url('card/' . $c['slug'])) ?>" target="_blank" title="Open public card" aria-label="Open public card"><?= icon('external') ?></a>
          <a class="btn-icon" href="<?= e(url('admin/cards/' . $c['id'] . '/edit')) ?>" title="Edit" aria-label="Edit"><?= icon('edit') ?></a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= pager_html($pager) ?>
<?php endif; ?>
