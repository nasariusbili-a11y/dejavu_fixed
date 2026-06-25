<?php

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->productModel  = $this->model('Product');
        $this->categoryModel = $this->model('Category');
    }

    /*
    |-----------------------------------------
    | USER LIST PRODUK
    |-----------------------------------------
    */
    public function index()
    {
        $data['produk'] = $this->productModel->getAllProducts();

        $this->view('user/produk', $data);
    }

    /*
    |-----------------------------------------
    | ADMIN MANAGE PRODUK
    |-----------------------------------------
    */
    public function manage()
    {
        $this->checkAdmin();

        $data['produk'] = $this->productModel->getAllProducts();

        $this->view('admin/products', $data);
    }

    /*
    |-----------------------------------------
    | FORM CREATE
    |-----------------------------------------
    */
    public function create()
    {
        $this->checkAdmin();

        $data['kategori'] = $this->categoryModel->getAll();

        $this->view('admin/add_product', $data);
    }

    /*
    |-----------------------------------------
    | STORE
    |-----------------------------------------
    */
    public function store()
    {
        $this->checkAdmin();

        $gambar = '';

        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === 0) {

            $uploadDir = __DIR__ . '/../../public/uploads/products/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $gambar = time() . '_' . basename($_FILES['gambar']['name']);

            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
        }

        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'nama_produk' => trim($_POST['nama_produk'] ?? ''),
            'deskripsi'   => trim($_POST['deskripsi'] ?? ''),
            'harga'       => $_POST['harga'] ?? 0,
            'stok'        => $_POST['stok'] ?? 0,
            'gambar'      => $gambar
        ];

        if ($this->productModel->insert($data)) {
            $_SESSION['success'] = 'Produk berhasil ditambahkan';
        } else {
            $_SESSION['error'] = 'Produk gagal ditambahkan';
        }

        header("Location: " . BASEURL . "/product/manage");
        exit;
    }

    /*
    |-----------------------------------------
    | EDIT
    |-----------------------------------------
    */
    public function edit($id)
    {
        $this->checkAdmin();

        $data['produk']   = $this->productModel->getProductById($id);
        $data['kategori'] = $this->categoryModel->getAll();

        $this->view('admin/edit_produk', $data);
    }

    /*
    |-----------------------------------------
    | UPDATE
    |-----------------------------------------
    */
    public function update()
    {
        $this->checkAdmin();

        $id = $_POST['id'] ?? null;

        $produkLama = $this->productModel->getProductById($id);

        $gambar = $produkLama['gambar'] ?? '';

        if (!empty($_FILES['gambar']['name']) && $_FILES['gambar']['error'] === 0) {

            $uploadDir = __DIR__ . '/../../public/uploads/products/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $gambar = time() . '_' . basename($_FILES['gambar']['name']);

            move_uploaded_file($_FILES['gambar']['tmp_name'], $uploadDir . $gambar);
        }

        $data = [
            'id'          => $id,
            'category_id' => $_POST['category_id'] ?? null,
            'nama_produk' => trim($_POST['nama_produk'] ?? ''),
            'deskripsi'   => trim($_POST['deskripsi'] ?? ''),
            'harga'       => $_POST['harga'] ?? 0,
            'stok'        => $_POST['stok'] ?? 0,
            'gambar'      => $gambar
        ];

        if ($this->productModel->update($data)) {
            $_SESSION['success'] = 'Produk berhasil diperbarui';
        } else {
            $_SESSION['error'] = 'Produk gagal diperbarui';
        }

        header("Location: " . BASEURL . "/product/manage");
        exit;
    }

    /*
    |-----------------------------------------
    | DELETE
    |-----------------------------------------
    */
    public function delete($id)
    {
        $this->checkAdmin();

        $produk = $this->productModel->getProductById($id);

        if (!empty($produk['gambar'])) {

            $file = __DIR__ . '/../../public/uploads/products/' . $produk['gambar'];

            if (file_exists($file)) {
                unlink($file);
            }
        }

        if ($this->productModel->delete($id)) {
            $_SESSION['success'] = 'Produk berhasil dihapus';
        } else {
            $_SESSION['error'] = 'Produk gagal dihapus';
        }

        header("Location: " . BASEURL . "/product/manage");
        exit;
    }

    /*
    |-----------------------------------------
    | DETAIL
    |-----------------------------------------
    */
    public function detail($id)
    {
        $data['produk'] = $this->productModel->getProductById($id);

        $this->view('user/detail_produk', $data);
    }

    /*
    |-----------------------------------------
    | CHECK ADMIN
    |-----------------------------------------
    */
    private function checkAdmin()
    {
        $user = $_SESSION['user'] ?? null;

        if (!$user || $user['role'] !== 'admin') {
            header("Location: " . BASEURL . "/auth");
            exit;
        }
    }
}