<?php

class AuthController extends Controller
{
    private $userModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->userModel = $this->model('User');
    }

    /*
    |-----------------------------------------
    | LOGIN PAGE (DEFAULT)
    |-----------------------------------------
    */
    public function index()
    {
        if (isset($_SESSION['user'])) {

            $role = $_SESSION['user']['role'] ?? '';

            header('Location: ' . BASEURL . (
                $role === 'admin'
                    ? '/admin/dashboard'
                    : '/user/dashboard'
            ));
            exit;
        }

        $this->view('auth/login');
    }

    /*
    |-----------------------------------------
    | ALIAS LOGIN (UNTUK /auth/login)
    |-----------------------------------------
    */
    public function login()
    {
        $this->index();
    }

    /*
    |-----------------------------------------
    | ADMIN LOGIN PAGE
    |-----------------------------------------
    */
    public function adminLogin()
    {
        $this->view('auth/admin_login');
    }

    /*
    |-----------------------------------------
    | REGISTER PAGE
    |-----------------------------------------
    */
    public function register()
    {
        $this->view('auth/register');
    }

    /*
    |-----------------------------------------
    | PROCESS LOGIN
    |-----------------------------------------
    */
    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $_SESSION['error'] = 'Email dan password wajib diisi';
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $user = $this->userModel->getByEmail($email);

        if (!$user) {
            $_SESSION['error'] = 'Email tidak ditemukan';
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        // VALIDASI PASSWORD (AMAN + SUPPORT LAMA)
        $valid =
            password_verify($password, $user['password']) ||
            md5($password) === $user['password'] ||
            $password === $user['password'];

        if (!$valid) {
            $_SESSION['error'] = 'Password salah';
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        // RESET SESSION SECURITY
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'    => (int)$user['id'],
            'nama'  => $user['nama'],
            'email' => $user['email'],
            'role'  => $user['role']
        ];

        // REDIRECT BERDASARKAN ROLE
        if ($user['role'] === 'admin') {
            header('Location: ' . BASEURL . '/admin/dashboard');
        } else {
            header('Location: ' . BASEURL . '/user/dashboard');
        }

        exit;
    }

    /*
    |-----------------------------------------
    | PROCESS REGISTER
    |-----------------------------------------
    */
    public function processRegister()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/auth/register');
            exit;
        }

        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $alamat   = trim($_POST['alamat'] ?? '');
        $no_hp    = trim($_POST['no_hp'] ?? '');

        if ($nama === '' || $email === '' || $password === '') {
            $_SESSION['error'] = 'Nama, email, password wajib diisi';
            header('Location: ' . BASEURL . '/auth/register');
            exit;
        }

        if ($this->userModel->emailExists($email)) {
            $_SESSION['error'] = 'Email sudah terdaftar';
            header('Location: ' . BASEURL . '/auth/register');
            exit;
        }

        $data = [
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password,
            'alamat'   => $alamat,
            'no_hp'    => $no_hp,
            'role'     => 'user'
        ];

        $result = $this->userModel->register($data);

        if ($result) {
            $_SESSION['success'] = 'Registrasi berhasil, silakan login';
            header('Location: ' . BASEURL . '/auth');
        } else {
            $_SESSION['error'] = 'Registrasi gagal';
            header('Location: ' . BASEURL . '/auth/register');
        }

        exit;
    }

    /*
    |-----------------------------------------
    | USER DASHBOARD
    |-----------------------------------------
    */
    public function dashboard()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $this->view('user/dashboard', [
            'user' => $_SESSION['user']
        ]);
    }

    /*
    |-----------------------------------------
    | LOGOUT
    |-----------------------------------------
    */
    public function logout()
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

        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}