<?php

class CartController extends Controller
{
    /**
     * Cek login user
     */
    private function checkLogin()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] != 'user'
        ) {
            header('Location:' . BASEURL);
            exit;
        }
    }

    /**
     * Tampilkan keranjang
     */
    public function index()
    {
        $this->checkLogin();

        $data['cart'] = $_SESSION['cart'] ?? [];

        $data['total'] = 0;

        foreach ($data['cart'] as $item) {
            $data['total'] +=
                ($item['harga'] * $item['qty']);
        }

        $this->view(
            'user/cart',
            $data
        );
    }

    /**
     * Tambah produk ke keranjang
     */
    public function add()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location:' . BASEURL . '/product');
            exit;
        }

        $productModel = $this->model('Product');

        $id  = (int) ($_POST['product_id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);

        if ($qty < 1) {
            $qty = 1;
        }

        $product = $productModel->getById($id);

        if (!$product) {

            $_SESSION['error'] =
                'Produk tidak ditemukan';

            header(
                'Location:' .
                BASEURL .
                '/product'
            );
            exit;
        }

        if ($product['stok'] <= 0) {

            $_SESSION['error'] =
                'Stok produk habis';

            header(
                'Location:' .
                BASEURL .
                '/product'
            );
            exit;
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $found = false;

        foreach ($_SESSION['cart'] as &$item) {

            if ($item['id'] == $id) {

                $newQty =
                    $item['qty'] + $qty;

                if (
                    $newQty >
                    $product['stok']
                ) {

                    $_SESSION['error'] =
                        'Jumlah melebihi stok tersedia';

                    header(
                        'Location:' .
                        BASEURL .
                        '/product'
                    );
                    exit;
                }

                $item['qty'] = $newQty;

                $found = true;
                break;
            }
        }

        unset($item);

        if (!$found) {

            if ($qty > $product['stok']) {

                $_SESSION['error'] =
                    'Jumlah melebihi stok tersedia';

                header(
                    'Location:' .
                    BASEURL .
                    '/product'
                );
                exit;
            }

            $_SESSION['cart'][] = [

                'id'          => $product['id'],
                'nama_produk' => $product['nama_produk'],
                'harga'       => $product['harga'],
                'gambar'      => $product['gambar'],
                'stok'        => $product['stok'],
                'qty'         => $qty

            ];
        }

        $_SESSION['success'] =
            'Produk berhasil ditambahkan ke keranjang';

        header(
            'Location:' .
            BASEURL .
            '/cart'
        );
        exit;
    }

    /**
     * Update jumlah produk
     */
    public function update()
    {
        $this->checkLogin();

        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location:' . BASEURL . '/cart');
            exit;
        }

        $id  = (int) ($_POST['id'] ?? 0);
        $qty = (int) ($_POST['qty'] ?? 1);

        if ($qty < 1) {
            $qty = 1;
        }

        if (!isset($_SESSION['cart'])) {

            $_SESSION['error'] =
                'Keranjang kosong';

            header(
                'Location:' .
                BASEURL .
                '/cart'
            );
            exit;
        }

        foreach ($_SESSION['cart'] as &$item) {

            if ($item['id'] == $id) {

                if (
                    isset($item['stok']) &&
                    $qty > $item['stok']
                ) {

                    $_SESSION['error'] =
                        'Jumlah melebihi stok tersedia';

                    header(
                        'Location:' .
                        BASEURL .
                        '/cart'
                    );
                    exit;
                }

                $item['qty'] = $qty;
                break;
            }
        }

        unset($item);

        $_SESSION['success'] =
            'Keranjang berhasil diperbarui';

        header(
            'Location:' .
            BASEURL .
            '/cart'
        );
        exit;
    }

    /**
     * Hapus item keranjang
     */
    public function remove($id = null)
    {
        $this->checkLogin();

        if (
            !isset($_SESSION['cart']) ||
            empty($_SESSION['cart'])
        ) {

            header(
                'Location:' .
                BASEURL .
                '/cart'
            );
            exit;
        }

        foreach (
            $_SESSION['cart']
            as $key => $item
        ) {

            if ($item['id'] == $id) {

                unset(
                    $_SESSION['cart'][$key]
                );

                break;
            }
        }

        $_SESSION['cart'] =
            array_values(
                $_SESSION['cart']
            );

        $_SESSION['success'] =
            'Produk berhasil dihapus';

        header(
            'Location:' .
            BASEURL .
            '/cart'
        );
        exit;
    }

    /**
     * Kosongkan keranjang
     */
    public function clear()
    {
        $this->checkLogin();

        unset($_SESSION['cart']);

        $_SESSION['success'] =
            'Keranjang berhasil dikosongkan';

        header(
            'Location:' .
            BASEURL .
            '/cart'
        );
        exit;
    }

    /**
     * Hitung total item
     */
    public function count()
    {
        $this->checkLogin();

        $total = 0;

        if (isset($_SESSION['cart'])) {

            foreach (
                $_SESSION['cart']
                as $item
            ) {
                $total += $item['qty'];
            }
        }

        return $total;
    }
}