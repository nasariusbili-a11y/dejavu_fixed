<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

$produk = $data['produk'] ?? [];

/*
|--------------------------------------------------------------------------
| HITUNG STATISTIK
|--------------------------------------------------------------------------
*/

$totalProduk = count($produk);

$totalStok = 0;
$produkHabis = 0;

foreach ($produk as $item) {

    $stok = $item['stok'] ?? $item['stock'] ?? 0;

    $totalStok += $stok;

    if ($stok <= 0) {
        $produkHabis++;
    }
}
?>

<div class="container-fluid mt-4">

    <!-- ALERT -->
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['success']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['error']); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <!-- HEADER -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <h2 class="fw-bold">Kelola Produk</h2>
                    <p class="text-muted mb-0">
                        Tambah, Edit dan Hapus Produk Dejavu Milkshake
                    </p>
                </div>

                <div class="mt-2">
                    <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-secondary">
                        ← Dashboard
                    </a>

                    <a href="<?= BASEURL ?>/admin/addProduct" class="btn btn-success">
                        + Tambah Produk
                    </a>
                </div>

            </div>

        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Produk</h6>
                    <h2 class="fw-bold text-primary"><?= $totalProduk; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Total Stok</h6>
                    <h2 class="fw-bold text-success"><?= $totalStok; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">
                    <h6 class="text-muted">Produk Habis</h6>
                    <h2 class="fw-bold text-danger"><?= $produkHabis; ?></h2>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Daftar Produk</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($produk)) : ?>

                            <?php $no = 1; foreach ($produk as $p) : ?>

                                <?php
                                    $gambar = $p['gambar'] ?? 'default-product.jpg';
                                    $nama   = $p['nama_produk'] ?? $p['name'] ?? '-';
                                    $kategori = $p['nama_kategori'] ?? $p['category'] ?? '-';
                                    $harga  = $p['harga'] ?? $p['price'] ?? 0;
                                    $stok   = $p['stok'] ?? $p['stock'] ?? 0;
                                ?>

                                <tr>

                                    <td><?= $no++; ?></td>

                                    <td>
                                        <img
                                            src="<?= BASEURL ?>/uploads/products/<?= htmlspecialchars($gambar); ?>"
                                            style="width:80px;height:80px;object-fit:cover;"
                                            class="img-thumbnail"
                                            onerror="this.src='<?= BASEURL ?>/assets/images/default-product.jpg'">
                                    </td>

                                    <td>
                                        <strong><?= htmlspecialchars($nama); ?></strong>
                                    </td>

                                    <td><?= htmlspecialchars($kategori); ?></td>

                                    <td>
                                        Rp <?= number_format($harga, 0, ',', '.'); ?>
                                    </td>

                                    <td>
                                        <?php if ($stok > 10): ?>
                                            <span class="badge bg-success"><?= $stok; ?></span>
                                        <?php elseif ($stok > 0): ?>
                                            <span class="badge bg-warning text-dark"><?= $stok; ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="<?= BASEURL ?>/admin/editProduct/<?= $p['id']; ?>" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <a href="<?= BASEURL ?>/admin/deleteProduct/<?= $p['id']; ?>" class="btn btn-danger btn-sm btn-delete">
                                            Hapus
                                        </a>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada produk.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();

        let url = this.href;

        Swal.fire({
            title: 'Hapus Produk?',
            text: 'Data tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });

    });
});
</script>

<?php require '../app/views/layouts/footer.php'; ?>