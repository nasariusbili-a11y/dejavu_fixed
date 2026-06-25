<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

$customers = $data['customers'] ?? [];
?>

<div class="container-fluid mt-4">

    <!-- HEADER -->
    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h2 class="mb-1">Data Pelanggan</h2>
                    <p class="text-muted mb-0">
                        Daftar seluruh pelanggan Dejavu Milkshake
                    </p>
                </div>

                <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-secondary">
                    ← Dashboard
                </a>

            </div>

        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow border-0">

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead class="table-light">

                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Pesanan</th>
                        <th>Total Belanja</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (!empty($customers)): ?>

                        <?php foreach ($customers as $c): ?>

                            <?php
                                $foto = !empty($c['foto'])
                                    ? $c['foto']
                                    : 'default-user.png';

                                $totalPesanan = $c['total_pesanan'] ?? 0;
                                $totalBelanja = $c['total_belanja'] ?? 0;
                            ?>

                            <tr>

                                <td><?= htmlspecialchars($c['id']) ?></td>

                                <!-- FOTO -->
                                <td width="80">

                                    <img
                                        src="<?= BASEURL ?>/uploads/profiles/<?= htmlspecialchars($foto) ?>"
                                        width="60"
                                        height="60"
                                        style="object-fit:cover"
                                        class="rounded-circle border">

                                </td>

                                <!-- NAMA -->
                                <td><?= htmlspecialchars($c['nama'] ?? '-') ?></td>

                                <!-- EMAIL -->
                                <td><?= htmlspecialchars($c['email'] ?? '-') ?></td>

                                <!-- NO HP -->
                                <td><?= htmlspecialchars($c['no_hp'] ?? '-') ?></td>

                                <!-- ALAMAT -->
                                <td>
                                    <?= htmlspecialchars($c['alamat'] ?? '-') ?>
                                </td>

                                <!-- PESANAN -->
                                <td>
                                    <span class="badge bg-primary">
                                        <?= $totalPesanan ?>
                                    </span>
                                </td>

                                <!-- TOTAL BELANJA -->
                                <td>
                                    Rp <?= number_format($totalBelanja, 0, ',', '.') ?>
                                </td>

                                <!-- STATUS -->
                                <td>
                                    <?php if ($totalPesanan > 0): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Baru</span>
                                    <?php endif; ?>
                                </td>

                                <!-- AKSI -->
                                <td>

                                    <a
                                        href="<?= BASEURL ?>/admin/customerDetail/<?= $c['id'] ?>"
                                        class="btn btn-info btn-sm">

                                        Detail

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Tidak ada data pelanggan
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>