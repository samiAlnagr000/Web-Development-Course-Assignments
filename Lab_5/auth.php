<?php

function start_user_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function require_login(): void
{
    start_user_session();

    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if (($_SESSION['account_type'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('غير مسموح: هذه الصفحة مخصصة للمدير فقط.');
    }
}

function is_admin(): bool
{
    start_user_session();
    return ($_SESSION['account_type'] ?? '') === 'admin';
}

function current_user_name(): string
{
    start_user_session();
    return $_SESSION['username'] ?? '';
}
