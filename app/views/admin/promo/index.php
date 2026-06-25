<?php require '../app/views/layouts/header.php'; ?>
<?php require '../app/views/layouts/navbar_admin.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-outline-dark">
            ← Dashboard
        </a>

        <a href="<?= BASEURL ?>/promo/create" class="btn btn-primary">
            + Tambah Promo
        </a>

    </div>

    <h3>Data Promo</h3>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Promo</th>
                <th>Produk</th>
                <th>Jenis Diskon</th>
                <th>Nilai</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php $no = 1; ?>
            <?php if (!empty($promo)) : ?>
                <?php foreach ($promo as $p) : ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $p['nama_promo']; ?></td>
                        <td><?= $p['nama_produk']; ?></td>
                        <td><?= $p['jenis_diskon']; ?></td>
                        <td><?= $p['nilai_diskon']; ?></td>
                        <td>
                            <?= $p['tanggal_mulai']; ?> - <?= $p['tanggal_selesai']; ?>
                        </td>
                        <td>
                            <span class="badge bg-<?= $p['status'] == 'Aktif' ? 'success' : 'secondary' ?>">
                                <?= $p['status']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="<?= BASEURL ?>/promo/edit/<?= $p['id']; ?>" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="<?= BASEURL ?>/promo/delete/<?= $p['id']; ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus promo ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data promo</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php require '../app/views/layouts/footer.php'; ?>