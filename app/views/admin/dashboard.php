<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

/*
|--------------------------------------------------------------------------
| FIX SAFE DATA (WAJIB BIAR TIDAK KOSONG / ERROR)
|--------------------------------------------------------------------------
*/

$totalProduk     = $data['produk'] ?? 0;
$totalPelanggan  = $data['pelanggan'] ?? 0;
$totalPesanan    = $data['pesanan'] ?? 0;
$totalPendapatan = $data['pendapatan']['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| FIX ARRAY FALLBACK (kalau model belum return array)
|--------------------------------------------------------------------------
*/

if (is_array($totalProduk)) {
    $totalProduk = $totalProduk['total'] ?? 0;
}

if (is_array($totalPelanggan)) {
    $totalPelanggan = $totalPelanggan['total'] ?? 0;
}

if (is_array($totalPesanan)) {
    $totalPesanan = $totalPesanan['total'] ?? 0;
}

?>

<div class="container-fluid mt-4">

    <!-- Banner -->
    <div class="card shadow border-0 mb-4">

        <img
            src="<?= BASEURL ?>/assets/images/posters/admin-banner.jpg"
            class="card-img-top"
            alt="Admin Banner"
            style="max-height:300px;object-fit:cover;"
            onerror="this.src='https://via.placeholder.com/1200x300?text=DejaVu+Milkshake+Admin';">

        <div class="card-body text-center">

            <h1 class="fw-bold">Dashboard Admin</h1>

            <p class="text-muted">

                Selamat Datang

                <strong>
                    <?= htmlspecialchars($_SESSION['user']['nama'] ?? 'Administrator'); ?>
                </strong>

                di Sistem Informasi Penjualan DejaVu Milkshake

            </p>

        </div>
    </div>

    <!-- Menu Admin -->
    <div class="row g-4">

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/admin/products" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>🧋</h1>
                        <h5>Kelola Produk</h5>
                        <p class="text-muted">Tambah, Edit dan Hapus Produk</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/promo" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>🎁</h1>
                        <h5>Kelola Promo</h5>
                        <p class="text-muted">Atur diskon dan promo produk</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/admin/orders" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>📦</h1>
                        <h5>Kelola Pesanan</h5>
                        <p class="text-muted">Lihat dan update status pesanan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/admin/customers" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>👥</h1>
                        <h5>Data Pelanggan</h5>
                        <p class="text-muted">Kelola akun pelanggan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/admin/reports" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>📋</h1>
                        <h5>Laporan Penjualan</h5>
                        <p class="text-muted">Data transaksi dan pendapatan</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/admin/profile" class="text-decoration-none">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <h1>⚙️</h1>
                        <h5>Profil Admin</h5>
                        <p class="text-muted">Kelola akun administrator</p>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASEURL ?>/auth/logout" class="text-decoration-none">
                <div class="card shadow h-100 border-danger">
                    <div class="card-body text-center">
                        <h1>🚪</h1>
                        <h5>Logout</h5>
                        <p class="text-danger">Keluar dari sistem</p>
                    </div>
                </div>
            </a>
        </div>

    </div>

    

<?php require '../app/views/layouts/footer.php'; ?>