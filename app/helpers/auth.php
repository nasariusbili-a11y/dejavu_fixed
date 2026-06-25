<?php

/**
 * Mengecek apakah user sudah login
 */
function isLoggedIn()
{
    return isset($_SESSION['user']) &&
           !empty($_SESSION['user']);
}

/**
 * Mengecek apakah user adalah admin
 */
function isAdmin()
{
    return isLoggedIn() &&
           isset($_SESSION['user']['role']) &&
           $_SESSION['user']['role'] === 'admin';
}

/**
 * Mengecek apakah user adalah pelanggan
 */
function isUser()
{
    return isLoggedIn() &&
           isset($_SESSION['user']['role']) &&
           $_SESSION['user']['role'] === 'user';
}

/**
 * Mengambil data user login
 */
function getUser()
{
    return $_SESSION['user'] ?? null;
}

/**
 * Mengambil ID user login
 */
function getUserId()
{
    return $_SESSION['user']['id'] ?? null;
}

/**
 * Mengambil nama user login
 */
function getUserName()
{
    return $_SESSION['user']['name'] ?? '';
}

/**
 * Mengambil email user login
 */
function getUserEmail()
{
    return $_SESSION['user']['email'] ?? '';
}

/**
 * Redirect jika belum login
 */
function requireLogin()
{
    if (!isLoggedIn()) {

        header('Location: ' . BASEURL . '/auth/login');
        exit;

    }
}

/**
 * Redirect jika bukan admin
 */
function requireAdmin()
{
    if (!isAdmin()) {

        header('Location: ' . BASEURL);
        exit;

    }
}

/**
 * Redirect jika bukan user
 */
function requireUser()
{
    if (!isUser()) {

        header('Location: ' . BASEURL);
        exit;

    }
}

/**
 * Logout user
 */
function logout()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}

/**
 * Flash Message
 */
function setFlash($message, $type = 'success')
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type'    => $type
    ];
}

/**
 * Ambil Flash Message
 */
function getFlash()
{
    if (isset($_SESSION['flash'])) {

        $flash = $_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;
    }

    return null;
}