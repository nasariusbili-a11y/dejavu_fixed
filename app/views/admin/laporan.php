<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

$orders = $data['orders'] ?? [];

/*
|--------------------------------------------------------------------------
| FIX SUMMARY SAFETY (BIAR TIDAK KOSONG / ERROR)
|--------------------------------------------------------------------------
*/

$summary = $data['summary'] ?? [];

/*
| fallback aman kalau controller belum kirim lengkap
*/
$totalTransaksi  = $summary['total_transaksi'] ?? count($orders);
$totalPendapatan  = $summary['total_penjualan'] ?? 0;

?>

<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <h2 class="fw-bold mb-1">
                        📊 Laporan Penjualan
                    </h2>

                    <p class="text-muted mb-0">
                        Laporan Transaksi Dejavu Milkshake
                    </p>
                </div>

                <div class="mt-2 mt-md-0">

                    <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-secondary">
                        ← Dashboard
                    </a>

                    <a href="<?= BASEURL ?>/report/exportPdf" class="btn btn-danger">
                        Export PDF
                    </a>

                    <button onclick="window.print()" class="btn btn-success">
                        Cetak
                    </button>

                </div>

            </div>

        </div>
    </div>

    <!-- FILTER -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <form method="GET">

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal"
                               value="<?= htmlspecialchars($_GET['tanggal_awal'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                               value="<?= htmlspecialchars($_GET['tanggal_akhir'] ?? '') ?>"
                               class="form-control">
                    </div>

                    <div class="col-md-4 d-flex align-items-end mb-3">

                        <button type="submit" class="btn btn-primary me-2">
                            Filter
                        </button>

                        <a href="<?= BASEURL ?>/report" class="btn btn-outline-secondary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- RINGKASAN -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Transaksi</h6>
                    <h2 class="fw-bold"><?= $totalTransaksi ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Pendapatan</h6>
                    <h4 class="text-success fw-bold">
                        Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Data Ditampilkan</h6>
                    <h2 class="fw-bold"><?= count($orders) ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL -->
    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            Data Penjualan
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($orders)): ?>

                        <?php $no = 1; foreach($orders as $order): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>#<?= $order['id'] ?></td>

                            <td><?= htmlspecialchars($order['nama'] ?? '-') ?></td>

                            <td>
                                <?= !empty($order['tanggal_pesanan'])
                                    ? date('d-m-Y H:i', strtotime($order['tanggal_pesanan']))
                                    : '-' ?>
                            </td>

                            <td>
                                Rp <?= number_format($order['total_harga'] ?? 0, 0, ',', '.') ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($order['metode_pembayaran'] ?? '-') ?>
                            </td>

                            <td>

                                <?php
                                $status = $order['status_pesanan'] ?? 'Menunggu';

                                if ($status == 'Selesai') {
                                    echo '<span class="badge bg-success">Selesai</span>';
                                } elseif ($status == 'Dikirim') {
                                    echo '<span class="badge bg-primary">Dikirim</span>';
                                } elseif ($status == 'Diproses') {
                                    echo '<span class="badge bg-warning text-dark">Diproses</span>';
                                } elseif ($status == 'Menunggu') {
                                    echo '<span class="badge bg-secondary">Menunggu</span>';
                                } elseif ($status == 'Dibatalkan') {
                                    echo '<span class="badge bg-danger">Dibatalkan</span>';
                                } else {
                                    echo '<span class="badge bg-dark">'.$status.'</span>';
                                }
                                ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="alert alert-warning mb-0">
                                    Tidak ada data penjualan ditemukan.
                                </div>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php require '../app/views/layouts/footer.php'; ?>