<?php

class AdminController extends Controller
{
    private $productModel;
    private $orderModel;
    private $userModel;
    private $categoryModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 🔒 hanya admin
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $this->productModel   = $this->model('Product');
        $this->orderModel     = $this->model('Order');
        $this->userModel      = $this->model('User');
        $this->categoryModel  = $this->model('Category'); // FIX ERROR KAMU
    }

    /*
    |-----------------------------------------
    | DASHBOARD
    |-----------------------------------------
    */
    public function dashboard()
    {
        $data['totalProduk']     = $this->productModel->countProducts();
        $data['totalPelanggan']  = $this->userModel->countUsers();
        $data['totalPesanan']    = $this->orderModel->countOrders();

        // 🔥 FIX: pendapatan pakai order total_harga (bukan order_items)
        $summary = $this->orderModel->getSalesSummary();

        $data['totalPendapatan'] = $summary['total_pendapatan'] ?? 0;

        // 🔥 FIX: method belum ada → dibuat fallback aman
        $data['latestOrders'] = method_exists($this->orderModel, 'getAllOrders')
            ? array_slice($this->orderModel->getAllOrders(), 0, 5)
            : [];

        $this->view('admin/dashboard', $data);
    }

    /*
    |-----------------------------------------
    | PESANAN
    |-----------------------------------------
    */
    public function orders()
    {
        $data['orders'] = $this->orderModel->getAllOrders();
        $this->view('admin/pesanan', $data);
    }

    public function detailOrder($id)
    {
        $data['order']  = $this->orderModel->getOrderById($id);
        $data['detail'] = $this->orderModel->getOrderDetail($id);

        $this->view('admin/detail_order', $data);
    }

    public function updateStatus($id)
    {
        $data['order'] = $this->orderModel->getOrderById($id);
        $this->view('admin/update_status', $data);
    }

    public function saveStatus()
    {
        $id     = $_POST['id'] ?? null;
        $status = $_POST['status'] ?? null;

        if (!$id || !$status) {
            $_SESSION['error'] = 'Data tidak lengkap';
            header('Location: ' . BASEURL . '/admin/orders');
            exit;
        }

        $this->orderModel->updateStatus($id, $status);

        $_SESSION['success'] = 'Status berhasil diperbarui';
        header('Location: ' . BASEURL . '/admin/orders');
        exit;
    }

    /*
    |-----------------------------------------
    | PRODUK
    |-----------------------------------------
    */
    public function products()
    {
        $data['produk'] = $this->productModel->getAllProducts();
        $this->view('admin/products', $data);
    }

    public function addProduct()
    {
        $data['kategori'] = $this->categoryModel->getAll();
        $this->view('admin/add_product', $data);
    }

    public function saveProduct()
    {
        $this->productModel->create($_POST);

        $_SESSION['success'] = 'Produk berhasil ditambahkan';
        header('Location: ' . BASEURL . '/admin/products');
        exit;
    }

    public function editProduct($id = null)
    {
        if (!$id) {
            header('Location:' . BASEURL . '/admin/products');
            exit;
        }

        $product = $this->productModel->getProductById($id);

        // 🔥 FIX ERROR "Data produk tidak ditemukan"
        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan';
            header('Location:' . BASEURL . '/admin/products');
            exit;
        }

        $data['produk']   = $product;
        $data['kategori'] = $this->categoryModel->getAll();

        $this->view('admin/edit_product', $data);
    }

    public function updateProduct()
	{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . BASEURL . '/admin/products');
        exit;
    }

    $id = $_POST['id'];

    // ambil data lama
    $old = $this->productModel->getProductById($id);

    $gambar = $old['gambar']; // default: gambar lama

    if (!empty($_FILES['gambar']['name'])) {

        $fileName = $_FILES['gambar']['name'];
        $tmpName  = $_FILES['gambar']['tmp_name'];

        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newName = uniqid('produk_') . '.' . $ext;

        $uploadPath = __DIR__ . '/../../public/uploads/products/';

        // buat folder jika belum ada
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // upload file baru
        move_uploaded_file($tmpName, $uploadPath . $newName);

        // hapus gambar lama (opsional tapi bagus)
        if (!empty($old['gambar']) && file_exists($uploadPath . $old['gambar'])) {
            unlink($uploadPath . $old['gambar']);
        }

        $gambar = $newName;
    }

    // data update
    $data = [
        'id'           => $id,
        'category_id'  => $_POST['category_id'],
        'nama_produk'  => $_POST['nama_produk'],
        'deskripsi'    => $_POST['deskripsi'],
        'harga'        => $_POST['harga'],
        'stok'         => $_POST['stok'],
        'gambar'       => $gambar
    ];

    $this->productModel->update($data);

    $_SESSION['success'] = 'Produk berhasil diupdate';
    header('Location: ' . BASEURL . '/admin/products');
    exit;
	}

    public function deleteProduct($id)
    {
        $this->productModel->delete($id);

        $_SESSION['success'] = 'Produk berhasil dihapus';
        header('Location: ' . BASEURL . '/admin/products');
        exit;
    }

    /*
    |-----------------------------------------
    | CUSTOMER
    |-----------------------------------------
    */
    public function customers()
    {
        $data['customers'] = $this->userModel->getCustomers();
        $this->view('admin/customers', $data);
    }

    /*
    |-----------------------------------------
    | REPORT
    |-----------------------------------------
    */
    public function reports()
    {
        $data['orders']  = $this->orderModel->getAllOrders();
        $data['summary'] = $this->orderModel->getSalesSummary();

        $this->view('admin/laporan', $data);
    }

    /*
    |-----------------------------------------
    | PROFILE
    |-----------------------------------------
    */
    public function profile()
    {
        $profileModel = $this->model('Profile');
        $id = $_SESSION['user']['id'];
        $data['admin'] = $profileModel->getUser($id);
        $this->view('admin/profile', $data);
    }

    public function updateProfile()
    {
        // Delegate ke ProfileController agar logika terpusat
        header('Location: ' . BASEURL . '/profile/updateAdmin');
        exit;
    }

    /*
    |-----------------------------------------
    | LOGOUT
    |-----------------------------------------
    */
    public function logout()
    {
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}