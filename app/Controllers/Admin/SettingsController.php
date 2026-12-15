<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Category;
use App\Services\Uploader;

/** A8: Settings — categories, homepage text + hero image, Privacy/Terms text, office details, admin users */
class SettingsController extends BaseController
{
    public function index(): void
    {
        $tab = (string)($_GET['tab'] ?? 'site');
        if (!in_array($tab, ['site', 'pages', 'categories', 'admins'], true)) $tab = 'site';
        $editCat = isset($_GET['cat']) ? Category::find((int)$_GET['cat']) : null;
        $editAdmin = isset($_GET['admin_id']) && $this->admin['role'] === 'super'
            ? q('SELECT id, name, email, role, active FROM admins WHERE id = ?', [(int)$_GET['admin_id']])->fetch() ?: null
            : null;
        $this->view('settings', [
            'title'      => 'Settings',
            'nav'        => 'settings',
            'tab'        => $tab,
            'categories' => Category::allWithCounts(),
            'parents'    => Category::parents(false),
            'editCat'    => $editCat,
            'admins'     => q('SELECT id, name, email, role, active, last_login, created_at FROM admins ORDER BY id')->fetchAll(),
            'editAdmin'  => $editAdmin,
        ]);
    }

    public function saveSite(): void
    {
        csrf_check();
        $fields = ['site_name' => 80, 'hero_eyebrow' => 80, 'hero_headline' => 120, 'office_address' => 300, 'office_phone' => 40, 'office_email' => 150, 'notify_email' => 150];
        foreach ($fields as $k => $max) {
            $v = mb_substr(trim((string)($_POST[$k] ?? '')), 0, $max);
            if (in_array($k, ['office_email', 'notify_email'], true) && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'Enter a valid email address for ' . str_replace('_', ' ', $k) . '.');
                redirect('admin/settings?tab=site');
            }
            set_setting($k, $v);
        }
        [$path, $err] = Uploader::image($_FILES['hero_image'] ?? null, 'site', 2000);
        if ($err) {
            flash('error', 'Hero image: ' . $err);
            redirect('admin/settings?tab=site');
        }
        if ($path) {
            Uploader::deletePublic(setting('hero_image'));
            set_setting('hero_image', $path);
        } elseif (!empty($_POST['hero_reset'])) {
            Uploader::deletePublic(setting('hero_image'));
            set_setting('hero_image', '');
        }
        admin_log('edit', 'settings', null, 'Homepage text / site details' . ($path ? ' + new hero image' : ''));
        flash('success', 'Site settings saved.');
        redirect('admin/settings?tab=site');
    }

    public function savePages(): void
    {
        csrf_check();
        set_setting('privacy_text', mb_substr(trim((string)($_POST['privacy_text'] ?? '')), 0, 60000));
        set_setting('terms_text', mb_substr(trim((string)($_POST['terms_text'] ?? '')), 0, 60000));
        admin_log('edit', 'settings', null, 'Privacy Policy and Terms text');
        flash('success', 'Privacy Policy and Terms saved.');
        redirect('admin/settings?tab=pages');
    }

    public function saveCategory(): void
    {
        csrf_check();
        $id = (int)($_POST['id'] ?? 0);
        $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 100);
        $parent = (int)($_POST['parent_id'] ?? 0) ?: null;
        $active = !empty($_POST['active']) ? 1 : 0;
        $sort = (int)($_POST['sort_order'] ?? 0);
        if ($name === '') {
            flash('error', 'Enter a category name.');
            redirect('admin/settings?tab=categories');
        }
        if ($parent) {
            $p = Category::find($parent);
            if (!$p || $p['parent_id'] || $parent === $id) {
                flash('error', 'Choose a top-level category as the parent.');
                redirect('admin/settings?tab=categories');
            }
            if ($id && q('SELECT id FROM categories WHERE parent_id = ? LIMIT 1', [$id])->fetch()) {
                flash('error', 'This category has sub-categories, so it must stay a top-level category.');
                redirect('admin/settings?tab=categories');
            }
        }
        if ($id) {
            q('UPDATE categories SET name = ?, slug = ?, parent_id = ?, active = ?, sort_order = ? WHERE id = ?', [$name, slugify($name), $parent, $active, $sort, $id]);
            admin_log('edit', 'category', $id, $name);
            flash('success', 'Category updated.');
        } else {
            q('INSERT INTO categories (name, slug, parent_id, active, sort_order) VALUES (?, ?, ?, ?, ?)', [$name, slugify($name), $parent, $active, $sort]);
            admin_log('create', 'category', (int)db()->lastInsertId(), $name);
            flash('success', 'Category added.');
        }
        redirect('admin/settings?tab=categories');
    }

    public function deleteCategory(string $id): void
    {
        csrf_check();
        $cat = Category::find($this->idOr404($id));
        if (!$cat) not_found();
        $used = (int)q('SELECT (SELECT COUNT(*) FROM businesses WHERE category_id = ? OR subcategory_id = ?) + (SELECT COUNT(*) FROM digital_cards WHERE category_id = ?)', [$cat['id'], $cat['id'], $cat['id']])->fetchColumn();
        if ($used > 0) {
            flash('error', "“{$cat['name']}” is used by {$used} card(s)/listing(s). Turn it off (inactive) instead of deleting it.");
            redirect('admin/settings?tab=categories');
        }
        q('DELETE FROM categories WHERE id = ?', [$cat['id']]);
        admin_log('delete', 'category', (int)$cat['id'], $cat['name']);
        flash('success', 'Category deleted.');
        redirect('admin/settings?tab=categories');
    }

    public function saveAdmin(): void
    {
        csrf_check();
        require_admin('super');
        $id = (int)($_POST['id'] ?? 0);
        $name = mb_substr(trim((string)($_POST['name'] ?? '')), 0, 80);
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
        $role = ($_POST['role'] ?? '') === 'super' ? 'super' : 'editor';
        $active = !empty($_POST['active']) ? 1 : 0;
        $pass = (string)($_POST['password'] ?? '');
        $back = 'admin/settings?tab=admins' . ($id ? '&admin_id=' . $id : '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Enter a name and a valid email.');
            redirect($back);
        }
        if (q('SELECT id FROM admins WHERE email = ? AND id <> ?', [$email, $id])->fetch()) {
            flash('error', 'Another admin already uses this email.');
            redirect($back);
        }
        if ((!$id && strlen($pass) < 8) || ($pass !== '' && strlen($pass) < 8)) {
            flash('error', 'Password must be at least 8 characters.');
            redirect($back);
        }
        if ($id === (int)$this->admin['id'] && (!$active || $role !== 'super')) {
            flash('error', 'You cannot deactivate yourself or remove your own super admin role.');
            redirect($back);
        }
        if ($id) {
            q('UPDATE admins SET name = ?, email = ?, role = ?, active = ? WHERE id = ?', [$name, $email, $role, $active, $id]);
            if ($pass !== '') q('UPDATE admins SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $id]);
            admin_log('edit', 'admin', $id, $name . ' <' . $email . '>' . ($pass !== '' ? ' (password changed)' : ''));
            flash('success', 'Admin updated.');
        } else {
            q('INSERT INTO admins (name, email, password_hash, role, active) VALUES (?, ?, ?, ?, ?)', [$name, $email, password_hash($pass, PASSWORD_DEFAULT), $role, $active]);
            admin_log('create', 'admin', (int)db()->lastInsertId(), $name . ' <' . $email . '>');
            flash('success', 'Admin added.');
        }
        redirect('admin/settings?tab=admins');
    }

    public function deleteAdmin(string $id): void
    {
        csrf_check();
        require_admin('super');
        $aid = $this->idOr404($id);
        if ($aid === (int)$this->admin['id']) {
            flash('error', 'You cannot delete your own account.');
            redirect('admin/settings?tab=admins');
        }
        $a = q('SELECT id, name, email FROM admins WHERE id = ?', [$aid])->fetch();
        if (!$a) not_found();
        q('DELETE FROM admins WHERE id = ?', [$aid]);
        admin_log('delete', 'admin', $aid, $a['name'] . ' <' . $a['email'] . '>');
        flash('success', 'Admin removed.');
        redirect('admin/settings?tab=admins');
    }
}
