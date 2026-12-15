<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Services\Mailer;

/** A1: Login, logout, reset password (separate from the public site). */
class AuthController
{
    public function login(): void
    {
        if (current_admin()) redirect('admin');
        $error = '';
        $email = '';
        if (is_post()) {
            csrf_check();
            $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
            $pass = (string)($_POST['password'] ?? '');
            if (rate_limited('admin_login', 10, 900)) {
                $error = 'Too many login attempts. Please wait 15 minutes and try again.';
            } else {
                $a = q('SELECT * FROM admins WHERE email = ? AND active = 1', [$email])->fetch();
                if ($a && password_verify($pass, $a['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['admin_id'] = (int)$a['id'];
                    if (password_needs_rehash($a['password_hash'], PASSWORD_DEFAULT)) {
                        q('UPDATE admins SET password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $a['id']]);
                    }
                    q('UPDATE admins SET last_login = NOW() WHERE id = ?', [$a['id']]);
                    q("DELETE FROM rate_limits WHERE ip = ? AND action = 'admin_login'", [client_ip()]);
                    redirect('admin');
                }
                $error = 'Email or password is incorrect.';
            }
        }
        render('admin/login', ['title' => 'Admin login', 'error' => $error, 'email' => $email], 'layouts/auth');
    }

    public function logout(): void
    {
        csrf_check();
        unset($_SESSION['admin_id']);
        session_regenerate_id(true);
        flash('success', 'You have been logged out.');
        redirect('admin/login');
    }

    public function forgot(): void
    {
        $sent = false;
        if (is_post()) {
            csrf_check();
            $email = mb_strtolower(trim((string)($_POST['email'] ?? '')));
            if (!rate_limited('admin_reset', 5, 3600)) {
                $a = q('SELECT * FROM admins WHERE email = ? AND active = 1', [$email])->fetch();
                if ($a) {
                    $token = bin2hex(random_bytes(32));
                    q('UPDATE admins SET reset_token_hash = ?, reset_expires = (NOW() + INTERVAL 1 HOUR) WHERE id = ?', [hash('sha256', $token), $a['id']]);
                    Mailer::send($a['email'], 'Reset your admin password', "Hello {$a['name']},\n\nUse this link within 1 hour to set a new password:\n"
                        . abs_url('admin/reset-password?token=' . $token) . "\n\nIf you did not ask for this, you can ignore this email.");
                }
            }
            $sent = true; // same answer whether or not the email exists
        }
        render('admin/forgot', ['title' => 'Reset password', 'sent' => $sent], 'layouts/auth');
    }

    public function reset(): void
    {
        $token = (string)($_GET['token'] ?? $_POST['token'] ?? '');
        $a = preg_match('/^[a-f0-9]{64}$/', $token)
            ? q('SELECT * FROM admins WHERE reset_token_hash = ? AND reset_expires > NOW() AND active = 1', [hash('sha256', $token)])->fetch()
            : null;
        $error = '';
        if ($a && is_post()) {
            csrf_check();
            $p1 = (string)($_POST['password'] ?? '');
            $p2 = (string)($_POST['password_confirm'] ?? '');
            if (strlen($p1) < 8) $error = 'Use at least 8 characters.';
            elseif ($p1 !== $p2) $error = 'The two passwords do not match.';
            else {
                q('UPDATE admins SET password_hash = ?, reset_token_hash = NULL, reset_expires = NULL WHERE id = ?', [password_hash($p1, PASSWORD_DEFAULT), $a['id']]);
                flash('success', 'Password changed. Please log in.');
                redirect('admin/login');
            }
        }
        render('admin/reset', ['title' => 'Set a new password', 'valid' => (bool)$a, 'token' => $token, 'error' => $error], 'layouts/auth');
    }
}
