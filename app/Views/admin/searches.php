<?php /** @var array $rows @var array $pager @var array $top @var array $none @var array $summary @var int $days @var string $only */ ?>
<div class="admin-head">
  <div>
    <h1>Search activity</h1>
    <p class="muted"><?= number_format((int)$summary['total']) ?> searches in the last <?= $days ?> days · <?= number_format((int)$summary['none']) ?> with no results</p>
  </div>
  <div class="btn-row">
    <form method="get" action="<?= e(url('admin/searches')) ?>" class="inline-form">
      <select name="days" aria-label="Period" onchange="this.form.submit()">
        <?php foreach ([7, 30, 90, 365] as $d): ?><option value="<?= $d ?>"<?= selected($days, $d) ?>>Last <?= $d ?> days</option><?php endforeach; ?>
      </select>
      <?php if ($only): ?><input type="hidden" name="only" value="<?= e($only) ?>"><?php endif; ?>
    </form>
    <a class="btn btn-outline btn-sm" href="<?= e(url('admin/searches/export')) ?>"><?= icon('download') ?> Export CSV</a>
  </div>
</div>

<div class="two-col">
  <section class="box">
    <h3><?= icon('search') ?> Top searches</h3>
    <?php if (!$top): ?><p class="muted">No searches yet.</p><?php else: ?>
      <table class="table compact"><thead><tr><th>Search</th><th>Times</th><th>Avg. results</th></tr></thead><tbody>
      <?php foreach ($top as $t): ?><tr><td><?= e($t['term']) ?></td><td><?= (int)$t['n'] ?></td><td><?= (int)$t['avg_results'] ?></td></tr><?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  </section>
  <section class="box">
    <h3><?= icon('alert') ?> Searches with no results</h3>
    <p class="muted small">Businesses people look for but cannot find — good leads for new listings.</p>
    <?php if (!$none): ?><p class="muted">None.</p><?php else: ?>
      <table class="table compact"><thead><tr><th>Search</th><th>Times</th><th>Last</th></tr></thead><tbody>
      <?php foreach ($none as $t): ?><tr><td><?= e($t['term']) ?></td><td><?= (int)$t['n'] ?></td><td><small><?= e(fmt_date($t['last_at'], 'd M')) ?></small></td></tr><?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  </section>
</div>

<nav class="tabs">
  <a class="tab<?= $only === '' ? ' active' : '' ?>" href="<?= e(url('admin/searches?days=' . $days)) ?>">All searches</a>
  <a class="tab<?= $only === 'none' ? ' active' : '' ?>" href="<?= e(url('admin/searches?days=' . $days . '&only=none')) ?>">No results only</a>
</nav>
<?php if (!$rows): ?>
  <div class="empty-sm">No searches in this period.</div>
<?php else: ?>
<div class="table-wrap">
  <table class="table">
    <thead><tr><th>Keyword</th><th>Category</th><th>City</th><th>Results</th><th>Date</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= $r['keyword'] !== null ? e($r['keyword']) : '<span class="muted">—</span>' ?></td>
        <td><?= e($r['category_name'] ?? '—') ?></td>
        <td><?= e($r['city'] ?? '—') ?></td>
        <td><?= (int)$r['results_count'] === 0 ? '<span class="badge badge-bad">0</span>' : (int)$r['results_count'] ?></td>
        <td><small><?= e(fmt_date($r['created_at'])) ?></small></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= pager_html($pager) ?>
<?php endif; ?>
