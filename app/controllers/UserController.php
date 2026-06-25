<?php

class UserController extends Controller
{
    private $userModel;
    private $orderModel;
    private $productModel;

    public function __construct()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'user'
        ) {
            header('Location: ' . BASEURL);
            exit;
        }

        $this->userModel    = $this->model('User');
        $this->orderModel   = $this->model('Order');
        $this->productModel = $this->model('Product');
    }

    /**
     * Dashboard User
     */
    public function dashboard()
    {
        $userId = $_SESSION['user']['id'];

        $data = [];

        $data['title'] = 'Dashboard User';

        $data['user'] =
            $this->userModel->getById($userId);

        if (
            method_exists(
                $this->orderModel,
                'countUserOrders'
            )
        ) {
            $data['jumlah_pesanan'] =
                $this->orderModel
                ->countUserOrders($userId);
        } else {
            $data['jumlah_pesanan'] = 0;
        }

        if (
            method_exists(
                $this->orderModel,
                'getUserOrders'
            )
        ) {
            $data['pesanan_terbaru'] =
                $this->orderModel
                ->getUserOrders($userId);
        } else {
            $data['pesanan_terbaru'] = [];
        }

        $this->view(
            'user/dashboard',
            $data
        );
    }

    /**
     * Profil User
     */
    public function profile()
    {
        $id = $_SESSION['user']['id'];

        $data['user'] =
            $this->userModel->getById($id);

        $this->view(
            'user/profile',
            $data
        );
    }

    /**
     * Form Edit Profil
     */
    public function editProfile()
    {
        $id = $_SESSION['user']['id'];

        $data['user'] =
            $this->userModel->getById($id);

        $this->view(
            'user/edit_profile',
            $data
        );
    }

    /**
     * Simpan Profil
     */
    public function updateProfile()
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {
            header(
                'Location:' .
                BASEURL .
                '/user/profile'
            );

            exit;
        }

        $data = [
            'id'      => $_SESSION['user']['id'],
            'nama'    => $_POST['nama'] ?? '',
            'email'   => $_POST['email'] ?? '',
            'alamat'  => $_POST['alamat'] ?? '',
            'no_hp'   => $_POST['no_hp'] ?? ''
        ];

        $this->userModel->updateProfile($data);

        $_SESSION['user']['nama'] =
            $data['nama'];

        $_SESSION['user']['email'] =
            $data['email'];

        header(
            'Location:' .
            BASEURL .
            '/user/profile'
        );

        exit;
    }

    /**
     * Riwayat Pesanan
     */
    public function orders()
    {
        $userId =
            $_SESSION['user']['id'];

        if (
            method_exists(
                $this->orderModel,
                'getUserOrders'
            )
        ) {
            $data['orders'] =
                $this->orderModel
                ->getUserOrders($userId);
        } else {
            $data['orders'] = [];
        }

        $this->view(
            'user/riwayat_pesanan',
            $data
        );
    }
	
	public function history()
{
    if (!isset($_SESSION['user']['id'])) {
        header('Location: ' . BASEURL . '/auth');
        exit;
    }

    $user_id = $_SESSION['user']['id'];

    $this->orderModel = $this->model('Order');

    $data['orders'] = $this->orderModel->getHistory($user_id);

    $this->view('user/riwayat_pesanan', $data);
}

    /**
     * Detail Pesanan
     */
    public function detailOrder($id = null)
    {
        if (!$id) {

            header(
                'Location:' .
                BASEURL .
                '/user/orders'
            );

            exit;
        }

        $data['order'] =
            $this->orderModel
            ->getOrderById($id);

        $data['detail'] =
            $this->orderModel
            ->getOrderDetail($id);

        $this->view(
            'user/detail_order',
            $data
        );
    }

    /**
     * Daftar Produk
     */
    public function products()
    {
        $data['products'] =
            $this->productModel
            ->getAllProducts();

        $this->view(
            'user/products',
            $data
        );
    }

    /**
     * Detail Produk
     */
    public function product($id = null)
    {
        if (!$id) {

            header(
                'Location:' .
                BASEURL .
                '/user/products'
            );

            exit;
        }

        $data['product'] =
            $this->productModel
            ->getProductById($id);

        $this->view(
            'user/product_detail',
            $data
        );
    }

    /**
     * Ubah Password
     */
    public function changePassword()
    {
        $this->view(
            'user/change_password'
        );
    }

    /**
     * Simpan Password Baru
     */
    public function updatePassword()
    {
        if (
            $_SERVER['REQUEST_METHOD']
            !== 'POST'
        ) {
            exit;
        }

        $password =
            $_POST['password'] ?? '';

        if (empty($password)) {

            header(
                'Location:' .
                BASEURL .
                '/user/changePassword'
            );

            exit;
        }

        $this->userModel->updatePassword(
            $_SESSION['user']['id'],
            $password
        );

        header(
            'Location:' .
            BASEURL .
            '/user/profile'
        );

        exit;
    }

    /**
     * Logout User
     */
    public function logout()
    {
        $_SESSION = [];

        session_destroy();

        header(
            'Location:' .
            BASEURL
        );

        exit;
    }
}