<?php

function current_user(): ?array
{
    static $user = false;

    if ($user === false) {
        $user = null;

        if (!empty($_SESSION['user_id'])) {
            $stmt = db()->prepare(
                'SELECT id, name, email, role, avatar, bio, created_at FROM users WHERE id = ? LIMIT 1'
            );

            $stmt->execute([$_SESSION['user_id']]);

            $user = $stmt->fetch() ?: null;
        }
    }

    return $user;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', t('login_required'));
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        http_response_code(403);
        exit(t('forbidden'));
    }
}

function guest_only(): void
{
    if (is_logged_in()) {
        if (is_admin()) {
            redirect('admin/index.php');
        }

        redirect('user/index.php');
    }
}
