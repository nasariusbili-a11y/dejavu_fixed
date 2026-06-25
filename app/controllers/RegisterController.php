<?php

class RegisterController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /*
    |-----------------------------------------
    | FORM REGISTER
    |-----------------------------------------
    */
    public function index()
    {
        $this->view('auth/register');
    }

    /*
    |-----------------------------------------
    | PROSES REGISTER — delegate ke AuthController
    |-----------------------------------------
    */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/register');
            exit;
        }

        $nama     = trim($_POST['nama'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($nama) || empty($email) || empty($password)) {
            $_SESSION['error'] = "Semua field wajib diisi";
            header('Location: ' . BASEURL . '/register');
            exit;
        }

        $userModel = $this->model('User');

        if ($userModel->getByEmail($email)) {
            $_SESSION['error'] = "Email sudah terdaftar";
            header('Location: ' . BASEURL . '/register');
            exit;
        }

        $data = [
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password, // model register() akan hash ini
            'alamat'   => '',
            'no_hp'    => '',
            'role'     => 'user'
        ];

        $result = $userModel->register($data);

        if ($result) {
            $_SESSION['success'] = "Registrasi berhasil, silakan login";
            header('Location: ' . BASEURL . '/auth');
        } else {
            $_SESSION['error'] = "Registrasi gagal, coba lagi";
            header('Location: ' . BASEURL . '/register');
        }

        exit;
    }
}
