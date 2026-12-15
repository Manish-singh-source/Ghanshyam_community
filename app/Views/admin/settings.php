<?php

/** @var string $tab @var array $categories @var array $parents @var ?array $editCat @var array $admins @var ?array $editAdmin @var array $admin */
$tabs = ['site' => 'Homepage & site', 'pages' => 'Privacy & Terms', 'categories' => 'Business categories', 'admins' => 'Admin users'];
$isSuper = $admin['role'] === 'super';
?>
<div class="admin-head">
  <div>
    <h1>Settings</h1>
    <p class="muted">Homepage text and hero image, footer pages, categories and admin users.</p>
  </div>
</div>
<nav class="tabs">
  <?php foreach ($tabs as $k => $label): ?>
    <a class="tab<?= $tab === $k ? ' active' : '' ?>" href="<?= e(url('admin/settings?tab=' . $k)) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>

<?php if ($tab === 'site'): ?>
  <form method="post" action="<?= e(url('admin/settings/site')) ?>" enctype="multipart/form-data" class="admin-form">
    <?= csrf_field() ?>
    <fieldset class="form-section">
      <legend><?= icon('home') ?><span>Homepage</span></legend>
      <div class="form-grid cols-2">
        <div class="field"><label for="hero_eyebrow">Eyebrow</label><input id="hero_eyebrow" name="hero_eyebrow" maxlength="80" value="<?= e(setting('hero_eyebrow')) ?>"></div>
        <div class="field"><label for="hero_headline">Headline <small class="muted">last word shows in cyan</small></label><input id="hero_headline" name="hero_headline" maxlength="120" value="<?= e(setting('hero_headline')) ?>"></div>
        <div class="field"><label for="site_name">Site / society name <small class="muted">shown in the logo</small></label><input id="site_name" name="site_name" maxlength="80" value="<?= e(setting('site_name')) ?>"></div>
        <div class="field span-2">
          <label for="hero_image">Hero image <small class="muted">JPG/PNG, max 2 MB, wide building photo works best</small></label>
          <div class="hero-setting">
            <img src="<?= e(setting('hero_image') ? url(setting('hero_image')) : asset('img/hero.png')) ?>" alt="Current hero image">
            <div class="stack">
              <input id="hero_image" name="hero_image" type="file" accept="image/jpeg,image/png">
              <?php if (setting('hero_image')): ?><label class="check check-sm"><input type="checkbox" name="hero_reset" value="1"> Go back to the default image</label><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </fieldset>
    <fieldset class="form-section">
      <legend><?= icon('building') ?><span>Office details</span></legend>
      <div class="form-grid cols-2">
        <div class="field span-2"><label for="office_address">Office address</label><textarea id="office_address" name="office_address" rows="2" maxlength="300"><?= e(setting('office_address')) ?></textarea></div>
        <div class="field"><label for="office_phone">Office phone</label><input id="office_phone" name="office_phone" maxlength="40" value="<?= e(setting('office_phone')) ?>"></div>
        <div class="field"><label for="office_email">Office email</label><input id="office_email" name="office_email" type="email" maxlength="150" value="<?= e(setting('office_email')) ?>"></div>
        <div class="field"><label for="notify_email">Send notifications to <small class="muted">new listings</small></label><input id="notify_email" name="notify_email" type="email" maxlength="150" value="<?= e(setting('notify_email')) ?>"></div>
      </div>
    </fieldset>
    <div class="form-actions"><button class="btn btn-primary" type="submit"><?= icon('check') ?> Save</button></div>
  </form>

<?php elseif ($tab === 'pages'): ?>
  <form method="post" action="<?= e(url('admin/settings/pages')) ?>" class="admin-form">
    <?= csrf_field() ?>
    <p class="muted">Formatting: start a line with <code>## </code> for a heading and <code>- </code> for a bullet. Leave a blank line between paragraphs.</p>
    <div class="field"><label for="privacy_text">Privacy Policy</label><textarea id="privacy_text" name="privacy_text" rows="14"><?= e(setting('privacy_text')) ?></textarea></div>
    <div class="field" style="margin-top:16px"><label for="terms_text">Terms of Use <small class="muted">linked from the consent tick on both forms</small></label><textarea id="terms_text" name="terms_text" rows="14"><?= e(setting('terms_text')) ?></textarea></div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= icon('check') ?> Save</button>
      <a class="btn btn-outline" href="<?= e(url('privacy-policy')) ?>" target="_blank">View Privacy Policy</a>
      <a class="btn btn-outline" href="<?= e(url('terms')) ?>" target="_blank">View Terms</a>
    </div>
  </form>

<?php elseif ($tab === 'categories'): ?>
  <div class="two-col wide-left">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Category</th>
            <th>Used by</th>
            <th>Active</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($categories as $c): ?>
            <tr class="<?= $c['parent_id'] ? 'sub-row' : '' ?><?= $c['active'] ? '' : ' is-done' ?>">
              <td><?= $c['parent_id'] ? '<span class="muted">↳</span> ' : '<strong>' ?><?= e($c['name']) ?><?= $c['parent_id'] ? '' : '</strong>' ?></td>
              <td><small><?= (int)$c['biz_count'] ?> listings · <?= (int)$c['card_count'] ?> cards</small></td>
              <td><?= $c['active'] ? '<span class="badge badge-ok">Yes</span>' : '<span class="badge badge-muted">No</span>' ?></td>
              <td class="actions">
                <a class="btn-icon" href="<?= e(url('admin/settings?tab=categories&cat=' . $c['id'])) ?>" aria-label="Edit"><?= icon('edit') ?></a>
                <?php if (!(int)$c['biz_count'] && !(int)$c['card_count']): ?>
                  <?= post_button('admin/categories/' . $c['id'] . '/delete', '', 'trash', 'btn-icon', 'Delete “' . $c['name'] . '”' . ($c['parent_id'] ? '' : ' and its sub-categories') . '?') ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <form method="post" action="<?= e(url('admin/categories')) ?>" class="box stack">
      <?= csrf_field() ?>
      <h3><?= icon($editCat ? 'edit' : 'plus') ?> <?= $editCat ? 'Edit category' : 'Add category' ?></h3>
      <?php if ($editCat): ?><input type="hidden" name="id" value="<?= (int)$editCat['id'] ?>"><?php endif; ?>
      <div class="field"><label for="cat-name">Name</label><input id="cat-name" name="name" required maxlength="100" value="<?= e($editCat['name'] ?? '') ?>"></div>
      <div class="field">
        <label for="cat-parent">Parent <small class="muted">leave empty for a main category</small></label>
        <select id="cat-parent" name="parent_id">
          <option value="">— Main category —</option>
          <?php foreach ($parents as $p): if ($editCat && (int)$p['id'] === (int)$editCat['id']) continue; ?>
            <option value="<?= (int)$p['id'] ?>" <?= selected($editCat['parent_id'] ?? '', $p['id']) ?>><?= e($p['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label for="cat-sort">Sort order</label><input id="cat-sort" name="sort_order" type="number" value="<?= (int)($editCat['sort_order'] ?? 0) ?>"></div>
      <label class="check"><input type="checkbox" name="active" value="1" <?= checked($editCat['active'] ?? 1) ?>> Active (shown in forms and search)</label>
      <div class="btn-row">
        <button class="btn btn-primary" type="submit"><?= icon('check') ?> <?= $editCat ? 'Save' : 'Add' ?></button>
        <?php if ($editCat): ?><a class="btn btn-outline" href="<?= e(url('admin/settings?tab=categories')) ?>">Cancel</a><?php endif; ?>
      </div>
    </form>
  </div>

<?php else: ?>
  <div class="two-col wide-left">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Last login</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($admins as $a): ?>
            <tr class="<?= $a['active'] ? '' : 'is-done' ?>">
              <td><strong><?= e($a['name']) ?></strong><?= (int)$a['id'] === (int)$admin['id'] ? ' <span class="badge badge-info">You</span>' : '' ?><?= $a['active'] ? '' : ' <span class="badge badge-muted">Inactive</span>' ?></td>
              <td><?= e($a['email']) ?></td>
              <td><?= $a['role'] === 'super' ? 'Super admin' : 'Editor' ?></td>
              <td><small><?= $a['last_login'] ? e(fmt_date($a['last_login'])) : 'Never' ?></small></td>
              <td class="actions">
                <?php if ($isSuper): ?>
                  <a class="btn-icon" href="<?= e(url('admin/settings?tab=admins&admin_id=' . $a['id'])) ?>" aria-label="Edit"><?= icon('edit') ?></a>
                  <?php if ((int)$a['id'] !== (int)$admin['id']): ?>
                    <?= post_button('admin/admins/' . $a['id'] . '/delete', '', 'trash', 'btn-icon', 'Remove admin ' . $a['name'] . '?') ?>
                  <?php endif; ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php if ($isSuper): ?>
      <form method="post" action="<?= e(url('admin/admins')) ?>" class="box stack" autocomplete="off">
        <?= csrf_field() ?>
        <h3><?= icon($editAdmin ? 'edit' : 'plus') ?> <?= $editAdmin ? 'Edit admin' : 'Add admin' ?></h3>
        <?php if ($editAdmin): ?><input type="hidden" name="id" value="<?= (int)$editAdmin['id'] ?>"><?php endif; ?>
        <div class="field"><label for="a-name">Name</label><input id="a-name" name="name" required maxlength="80" value="<?= e($editAdmin['name'] ?? '') ?>"></div>
        <div class="field"><label for="a-email">Email</label><input id="a-email" name="email" type="email" required maxlength="150" value="<?= e($editAdmin['email'] ?? '') ?>"></div>
        <div class="field"><label for="a-role">Role</label>
          <select id="a-role" name="role">
            <option value="editor" <?= selected($editAdmin['role'] ?? 'editor', 'editor') ?>>Editor — everything except admin users</option>
            <option value="super" <?= selected($editAdmin['role'] ?? '', 'super') ?>>Super admin — can manage admin users</option>
          </select>
        </div>
        <div class="field"><label for="a-pass">Password <small class="muted"><?= $editAdmin ? 'leave empty to keep the current one' : 'at least 8 characters' ?></small></label>
          <input id="a-pass" name="password" type="password" minlength="8" autocomplete="new-password" <?= $editAdmin ? '' : 'required' ?>>
        </div>
        <label class="check"><input type="checkbox" name="active" value="1" <?= checked($editAdmin['active'] ?? 1) ?>> Active (can log in)</label>
        <div class="btn-row">
          <button class="btn btn-primary" type="submit"><?= icon('check') ?> <?= $editAdmin ? 'Save' : 'Add admin' ?></button>
          <?php if ($editAdmin): ?><a class="btn btn-outline" href="<?= e(url('admin/settings?tab=admins')) ?>">Cancel</a><?php endif; ?>
        </div>
      </form>
    <?php else: ?>
      <div class="box">
        <p class="muted">Only a super admin can add or change admin users. To change your own password, use “Forgot password” on the login page.</p>
      </div>
    <?php endif; ?>
  </div>
<?php endif; ?>