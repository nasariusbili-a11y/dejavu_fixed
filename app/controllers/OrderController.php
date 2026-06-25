<?php

class OrderController extends Controller
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /*
    |---------------------------------------
    | CHECKOUT
    |---------------------------------------
    */
    public function checkout()
    {
        $this->authUser();

        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            $_SESSION['error'] = 'Keranjang masih kosong';
            header('Location: ' . BASEURL . '/cart');
            exit;
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $this->view('user/checkout', [
            'cart'  => $cart,
            'total' => $total
        ]);
    }

    /*
    |---------------------------------------
    | PROSES ORDER
    |---------------------------------------
    */
    public function process()
    {
        $this->authUser();

        $cart = $_SESSION['cart'] ?? [];

        if (empty($cart)) {
            $_SESSION['error'] = 'Keranjang kosong';
            header('Location: ' . BASEURL . '/cart');
            exit;
        }

        // 🔥 FORCE VALID USER ID
        $userId = isset($_SESSION['user']['id'])
            ? (int)$_SESSION['user']['id']
            : 0;

        if ($userId <= 0) {
            die("ERROR: USER ID TIDAK VALID DI SESSION");
        }

        $metode = $_POST['metode_pembayaran'] ?? 'Transfer Bank';

        $orderModel   = $this->model('Order');
        $productModel = $this->model('Product');

        $totalHarga = 0;

        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['qty'];
        }

        // 🔥 CREATE ORDER
        $orderId = $orderModel->createOrder(
            $userId,
            $totalHarga,
            $metode
        );

        if (!$orderId) {
            die("ERROR: ORDER GAGAL DISIMPAN KE DATABASE");
        }

        // 🔥 INSERT DETAIL ORDER
        foreach ($cart as $item) {

            $subtotal = $item['harga'] * $item['qty'];

            $orderModel->insertDetail(
                $orderId,
                $item['id'],
                $item['qty'],
                $item['harga'],
                $subtotal
            );

            $productModel->reduceStock(
                $item['id'],
                $item['qty']
            );
        }

        unset($_SESSION['cart']);

        $_SESSION['success'] = 'Pesanan berhasil dibuat';

        header('Location: ' . BASEURL . '/order/Orders');
        exit;
    }

    /*
    |---------------------------------------
    | RIWAYAT PESANAN
    |---------------------------------------
    */
    public function Orders()
    {
        $this->authUser();

        $userId = $_SESSION['user']['id'];

        if ($userId <= 0) {
            die("ERROR: USER ID SESSION KOSONG");
        }

        $orderModel = $this->model('Order');

        $orders = $orderModel->getHistory($userId);

        $this->view('user/riwayat_pesanan', [
            'orders' => $orders
        ]);
    }

    /*
    |---------------------------------------
    | DETAIL PESANAN
    |---------------------------------------
    */
    public function detail($id = null)
    {
        $this->authUser();

        if (!$id) {
            header('Location: ' . BASEURL . '/order/Orders');
            exit;
        }

        $orderModel = $this->model('Order');

        $order  = $orderModel->getOrderById($id);
        $detail = $orderModel->getOrderDetail($id);

        if (!$order) {
            $_SESSION['error'] = 'Pesanan tidak ditemukan';
            header('Location: ' . BASEURL . '/order/Orders');
            exit;
        }

        $this->view('user/order_detail', [
            'order'  => $order,
            'detail' => $detail
        ]);
    }

    /*
    |---------------------------------------
    | ADMIN
    |---------------------------------------
    */
    public function manage()
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $this->view('admin/pesanan', [
            'orders' => $orderModel->getAllOrders()
        ]);
    }

    public function adminDetail($id)
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $this->view('admin/detail_order', [
            'order'  => $orderModel->getOrderById($id),
            'detail' => $orderModel->getOrderDetail($id)
        ]);
    }

    public function updateStatus()
	{
    $this->authAdmin();

    $id     = $_POST['id'] ?? null;
    $status = $_POST['status'] ?? null;

    if (!$id || !$status) {
        $_SESSION['error'] = 'Data tidak lengkap';
        header('Location: ' . BASEURL . '/order/manage');
        exit;
    }

    $orderModel = $this->model('Order');

    $orderModel->updateStatus($id, $status);

    $_SESSION['success'] = 'Status berhasil diperbarui';

    header('Location: ' . BASEURL . '/order/manage');
    exit;
	}

    /*
    |---------------------------------------
    | AUTH
    |---------------------------------------
    */
    private function authUser()
    {
        if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
            header('Location: ' . BASEURL . '/auth/login');
            exit;
        }

        if ($_SESSION['user']['role'] !== 'user') {
            header('Location: ' . BASEURL);
            exit;
        }
    }

    private function authAdmin()
    {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . BASEURL);
            exit;
        }
    }
	
	public function index()
    {
        $orderModel = $this->model('Order');

        $data['orders'] = $orderModel->getAllOrders();

        $this->view('admin/pesanan', $data);
    }
}
