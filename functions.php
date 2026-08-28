<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin()
{
    if (!isLoggedIn()) {
        return false;
    }

    $currentUser = trim($_SESSION['username'] ?? '');
    $currentEmail = trim($_SESSION['email'] ?? '');

    $adminList = [
        'Piyakorn',
        'Wuttipat',
        'Tanutan'
    ];

    return in_array($currentUser, $adminList, true) || in_array($currentEmail, $adminList, true);
}

function getCurrentUser()
{
    return $_SESSION['username'] ?? null;
}

function redirect($path)
{
    header('Location: ' . $path);
    exit;
}

function setRememberMeCookie($username)
{
    if (isset($_POST['remember_me']) && ($_POST['remember_me'] === 'on' || $_POST['remember_me'] === '1')) {
        setcookie('remember_user', $username, time() + 60 * 60 * 24 * 30, '/');
    } else {
        setcookie('remember_user', '', time() - 3600, '/');
    }
}
