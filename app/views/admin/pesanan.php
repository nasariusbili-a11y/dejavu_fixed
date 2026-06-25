<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';
?>

<div class="container-fluid mt-4">

    <!-- Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <h2 class="fw-bold mb-1">
                        Kelola Pesanan
                    </h2>

                    <p class="text-muted mb-0">
                        Manajemen Pesanan Dejavu Milkshake
                    </p>
                </div>

                <div class="mt-2 mt-md-0">
                    <a href="<?= BASEURL ?>/admin/dashboard"
                       class="btn btn-secondary">
                        ← Dashboard
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- Statistik -->
    <div class="row mb-4">

        <div class="col-md-3">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center">

                    <h6 class="text-muted">
                        Total Pesanan
                    </h6>

                    <h2 class="fw-bold text-primary">
                       <?= count($orders ?? []) ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <!-- Notifikasi -->
    <?php if (isset($_SESSION['success'])) : ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= $_SESSION['success']; ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?= $_SESSION['error']; ?>

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <!-- Tabel Pesanan -->
    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">
            Daftar Pesanan
        </div>

        <div class="card-body">

            <?php if (!empty($data['orders'])) : ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>
                                <th width="80">ID</th>
                                <th width="140">Tanggal</th>
                                <th>Customer</th>
                                <th width="150">Total</th>
                                <th width="150">Pembayaran</th>
                                <th width="130">Status</th>
                                <th width="220">Aksi</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($data['orders'] as $o) : ?>

                            <tr>

                                <td>
                                    <strong>#<?= $o['id'] ?></strong>
                                </td>

                                <td>
                                    <?= date(
                                        'd-m-Y H:i',
                                        strtotime($o['tanggal_pesanan'])
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($o['nama']) ?>
                                </td>

                                <td>
                                    Rp <?= number_format($o['total_harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($o['metode_pembayaran']) ?>
                                </td>

                                <td>

                                    <?php
                                    $badge = 'secondary';

                                    switch ($o['status_pesanan']) {

                                        case 'Menunggu':
                                            $badge = 'warning';
                                            break;

                                        case 'Diproses':
                                            $badge = 'info';
                                            break;

                                        case 'Dikirim':
                                            $badge = 'primary';
                                            break;

                                        case 'Selesai':
                                            $badge = 'success';
                                            break;

                                        case 'Dibatalkan':
                                            $badge = 'danger';
                                            break;
                                    }
                                    ?>

                                    <span class="badge bg-<?= $badge ?>">
                                        <?= $o['status_pesanan'] ?>
                                    </span>

                                </td>

                                <td>

                                    <a href="<?= BASEURL ?>/admin/detailOrder/<?= $o['id'] ?>"
                                       class="btn btn-info btn-sm">
                                        Detail
                                    </a>

                                    <a href="<?= BASEURL ?>/admin/updateStatus/<?= $o['id'] ?>"
                                       class="btn btn-primary btn-sm">
                                        Update Status
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else : ?>

                <div class="alert alert-warning mb-0">
                    Belum ada data pesanan.
                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>