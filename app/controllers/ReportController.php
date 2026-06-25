<?php

class ReportController extends Controller
{
    // =========================
    // INDEX (LAPORAN UTAMA)
    // =========================
    public function index()
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $data['orders'] = $orderModel->getAllOrders();
        $data['summary'] = $orderModel->getSalesSummary();

        $this->view('admin/laporan', $data);
    }

    // =========================
    // GRAFIK PENJUALAN
    // =========================
    public function grafik()
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $data['grafik'] = $orderModel->getMonthlySales();

        $this->view('admin/grafik', $data);
    }

    // =========================
    // PRODUK TERLARIS
    // =========================
    public function produkTerlaris()
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $data['produk'] = $orderModel->getBestSellingProducts();

        $this->view('admin/grafik_produk', $data);
    }

    // =========================
    // EXPORT / VIEW PDF
    // =========================
    public function exportPdf()
    {
        $this->authAdmin();

        $orderModel = $this->model('Order');

        $data['orders'] = $orderModel->getAllOrders();
        $data['summary'] = $orderModel->getSalesSummary();

        $this->view('admin/laporan_pdf', $data);
    }

    // =========================
    // FUNCTION AUTH ADMIN (BIAR RAPI)
    // =========================
    private function authAdmin()
    {
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] != 'admin'
        ) {
            header('Location:' . BASEURL);
            exit;
        }
    }
}