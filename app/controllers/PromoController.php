<?php

class PromoController extends Controller
{
    private $promoModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->promoModel = $this->model('Promo');
    }

    // =========================
    // LIST PROMO
    // =========================
    public function index()
    {
        $this->requireAdmin();

        $data['promo'] = $this->promoModel->getAll();

        $this->view('admin/promo/index', $data);
    }

    // =========================
    // CREATE FORM
    // =========================
    public function create()
    {
        $this->requireAdmin();

        $data['products'] = $this->model('Product')->getAll();

        $this->view('admin/promo/create', $data);
    }

    // =========================
    // STORE DATA
    // =========================
    public function store()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'product_id'     => $_POST['product_id'],
                'nama_promo'     => $_POST['nama_promo'],
                'jenis_diskon'   => $_POST['jenis_diskon'],
                'nilai_diskon'   => $_POST['nilai_diskon'],
                'tanggal_mulai'  => $_POST['tanggal_mulai'],
                'tanggal_selesai'=> $_POST['tanggal_selesai'],
                'status'         => $_POST['status']
            ];

            $this->promoModel->insert($data);

            header('Location: ' . BASEURL . '/promo');
            exit;
        }
    }

    // =========================
    // EDIT FORM
    // =========================
    public function edit($id)
    {
        $this->requireAdmin();

        $data['promo'] = $this->promoModel->getById($id);
        $data['products'] = $this->model('Product')->getAll();

        $this->view('admin/promo/edit', $data);
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update($id)
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [
                'product_id'     => $_POST['product_id'],
                'nama_promo'     => $_POST['nama_promo'],
                'jenis_diskon'   => $_POST['jenis_diskon'],
                'nilai_diskon'   => $_POST['nilai_diskon'],
                'tanggal_mulai'  => $_POST['tanggal_mulai'],
                'tanggal_selesai'=> $_POST['tanggal_selesai'],
                'status'         => $_POST['status']
            ];

            $this->promoModel->update($id, $data);

            header('Location: ' . BASEURL . '/promo');
            exit;
        }
    }

    // =========================
    // DELETE DATA
    // =========================
    public function delete($id)
    {
        $this->requireAdmin();

        $this->promoModel->delete($id);

        header('Location: ' . BASEURL . '/promo');
        exit;
    }

    // =========================
    // PROMO AKTIF
    // =========================
    public function active()
    {
        $this->requireAdmin();

        $data['promo'] = $this->promoModel->getActivePromos();

        $this->view('admin/promo/active', $data);
    }
}