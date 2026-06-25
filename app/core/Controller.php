<?php

class Controller
{
    /**
     * Memanggil model
     */
    public function model($model)
    {
        $file = __DIR__ . '/../models/' . $model . '.php';

        if (!file_exists($file)) {

            die(
                "Model <b>{$model}</b> tidak ditemukan."
            );

        }

        require_once $file;

        return new $model();
    }

    /**
     * Memanggil view
     */
    public function view($view, $data = [])
    {
        $file = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($file)) {

            die(
                "View <b>{$view}</b> tidak ditemukan."
            );

        }

        extract($data);

        require_once $file;
    }

    /**
     * Redirect halaman
     */
    public function redirect($url = '')
    {
        header('Location: ' . BASEURL . '/' . $url);
        exit;
    }

    /**
     * Cek login
     */
    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    /**
     * Cek role admin
     */
    public function isAdmin()
	{
    if (!isset($_SESSION['user'])) {
        return false;
    }

    return isset($_SESSION['user']['role']) &&
           $_SESSION['user']['role'] === 'admin';
	}

    /**
     * Wajib login
     */
    public function requireLogin()
    {
        if (!$this->isLoggedIn()) {

            header('Location: ' . BASEURL . '/auth/login');
            exit;

        }
    }

    /**
     * Wajib admin
     */
    public function requireAdmin()
	{
    if (!$this->isAdmin()) {
        header('Location: ' . BASEURL . '/auth/login');
        exit;
    }
	}

    /**
     * Set flash message
     */
    public function setFlash($message, $type = 'success')
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type'    => $type
        ];
    }

    /**
     * Ambil flash message
     */
    public function getFlash()
    {
        if (isset($_SESSION['flash'])) {

            $flash = $_SESSION['flash'];

            unset($_SESSION['flash']);

            return $flash;
        }

        return null;
    }
}