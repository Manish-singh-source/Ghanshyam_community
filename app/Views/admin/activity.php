<?php /** @var array $rows @var array $pager */
$link = function (array $l): string {
    if (!$l['item_id']) return '';
    $map = ['card' => 'admin/cards/', 'listing' => 'admin/listings/'];
    if (!isset($map[$l['item_type']]) || $l['action'] === 'delete') return '';
    return url($map[$l['item_type']] . $l['item_id']);
};
?>
<div class="admin-head">
  <div>
    <h1>Activity log</h1>
    <p class="muted">Every approve, reject, edit and delete, with the admin’s name and time.</p>
  </div>
</div>
<?php if (!$rows): ?>
  <div class="empty-sm">No activity yet.</div>
<?php else: ?>
<div class="table-wrap">
  <table class="table">
    <thead><tr><th>Time</th><th>Admin</th><th>Action</th><th>Item</th><th>Details</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $l): $href = $link($l); ?>
      <tr>
        <td><small><?= e(fmt_date($l['created_at'])) ?></small></td>
        <td><?= e($l['admin_name']) ?></td>
        <td><span class="badge badge-<?= in_array($l['action'], ['delete', 'reject', 'suspend'], true) ? 'bad' : ($l['action'] === 'approve' ? 'ok' : 'info') ?>"><?= e(str_replace('_', ' ', $l['action'])) ?></span></td>
        <td><?= e(ucfirst($l['item_type'])) ?><?= $l['item_id'] ? ' #' . (int)$l['item_id'] : '' ?></td>
        <td><?= $href ? '<a href="' . e($href) . '">' . e($l['details']) . '</a>' : e($l['details']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= pager_html($pager) ?>
<?php endif; ?>
