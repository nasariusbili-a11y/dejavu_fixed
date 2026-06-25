<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

// proteksi session
if (
    !isset($_SESSION['user']) ||
    $_SESSION['user']['role'] !== 'admin'
) {
    header('Location: ' . BASEURL);
    exit;
}

// amanin kategori
$kategori = $data['kategori'] ?? [];
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-secondary">
            ← Dashboard
        </a>

        <a href="<?= BASEURL ?>/product/manage" class="btn btn-primary">
            Kelola Produk
        </a>

    </div>

    <?php if(isset($_SESSION['success'])) : ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']) ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])) : ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Produk Baru</h4>
        </div>

        <div class="card-body">

            <form action="<?= BASEURL ?>/product/store" method="POST" enctype="multipart/form-data">

                <!-- NAMA PRODUK -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control"
                           placeholder="Masukkan nama produk" required>
                </div>

                <!-- KATEGORI -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php if (!empty($kategori)) : ?>
                            <?php foreach($kategori as $k) : ?>
                                <option value="<?= $k['id'] ?>">
                                    <?= htmlspecialchars($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <option value="">Kategori belum tersedia</option>
                        <?php endif; ?>

                    </select>
                </div>

                <!-- HARGA & STOK -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" min="0" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" min="0" required>
                    </div>

                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi Produk</label>
                    <textarea name="deskripsi" rows="4" class="form-control" required></textarea>
                </div>

                <!-- GAMBAR -->
                <div class="mb-3">
                    <label class="form-label">Gambar Produk</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                </div>

                <!-- PREVIEW -->
                <div class="mb-3 text-center">
                    <img id="preview"
                         src="<?= BASEURL ?>/assets/images/no-image.png"
                         class="img-thumbnail"
                         style="max-width:250px;">
                </div>

                <!-- BUTTON -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">
                        Simpan Produk
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.getElementById('gambar').addEventListener('change', function(e) {
    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function(event) {
            document.getElementById('preview').src = event.target.result;
        }

        reader.readAsDataURL(file);
    }
});
</script>

<?php require '../app/views/layouts/footer.php'; ?>