<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('Location: ' . BASEURL);
    exit;
}

// DATA AMAN
$produk   = $data['produk'] ?? null;
$kategori = $data['kategori'] ?? [];

if (!$produk) {
    echo "<div class='container mt-4'>
            <div class='alert alert-danger'>
                Data produk tidak ditemukan
            </div>
          </div>";
    require '../app/views/layouts/footer.php';
    exit;
}
?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">

        <a href="<?= BASEURL ?>/admin/products" class="btn btn-secondary">
            ← Kembali
        </a>

        <a href="<?= BASEURL ?>/product" class="btn btn-primary">
            Lihat Produk
        </a>

    </div>

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4 class="mb-0">Edit Produk</h4>
        </div>

        <div class="card-body">

            <form action="<?= BASEURL ?>/admin/updateProduct" method="POST" enctype="multipart/form-data">

                <!-- ID -->
                <input type="hidden" name="id"
                       value="<?= htmlspecialchars($produk['id'] ?? '') ?>">

                <!-- NAMA PRODUK -->
                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text"
                           name="nama_produk"
                           class="form-control"
                           value="<?= htmlspecialchars($produk['nama_produk'] ?? '') ?>"
                           required>
                </div>

                <!-- KATEGORI -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="category_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php if (!empty($kategori)) : ?>
                            <?php foreach ($kategori as $k) : ?>
                                <option value="<?= $k['id'] ?>"
                                    <?= (isset($produk['category_id']) && $produk['category_id'] == $k['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($k['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>

                    </select>
                </div>

                <!-- HARGA & STOK -->
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number"
                               name="harga"
                               class="form-control"
                               value="<?= htmlspecialchars($produk['harga'] ?? 0) ?>"
                               min="0"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number"
                               name="stok"
                               class="form-control"
                               value="<?= htmlspecialchars($produk['stok'] ?? 0) ?>"
                               min="0"
                               required>
                    </div>

                </div>

                <!-- DESKRIPSI -->
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi"
                              class="form-control"
                              rows="4"
                              required><?= htmlspecialchars($produk['deskripsi'] ?? '') ?></textarea>
                </div>

                <!-- GAMBAR LAMA -->
                <div class="mb-3 text-center">

                    <?php
                        $gambar = $produk['gambar'] ?? '';
                        $imgPath = BASEURL . '/uploads/products/' . $gambar;
                    ?>

                    <?php if (!empty($gambar)) : ?>
                        <img src="<?= $imgPath ?>"
                             class="img-thumbnail"
                             style="max-width:200px;">
                    <?php else : ?>
                        <img src="<?= BASEURL ?>/assets/images/no-image.png"
                             class="img-thumbnail"
                             style="max-width:200px;">
                    <?php endif; ?>

                </div>

                <!-- UPLOAD GAMBAR BARU -->
                <div class="mb-3">
                    <label class="form-label">Ganti Gambar (opsional)</label>
                    <input type="file"
                           name="gambar"
                           class="form-control"
                           accept="image/*">
                </div>

                <!-- PREVIEW -->
                <div class="mb-3 text-center">
                    <img id="preview"
                         class="img-thumbnail"
                         style="max-width:200px; display:none;">
                </div>

                <!-- BUTTON -->
                <div class="d-grid">

                    <button type="submit" class="btn btn-success">
                        Update Produk
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>
document.querySelector('input[name="gambar"]').addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function(event) {
            const preview = document.getElementById('preview');
            preview.src = event.target.result;
            preview.style.display = 'block';
        }

        reader.readAsDataURL(file);
    }
});
</script>

<?php require '../app/views/layouts/footer.php'; ?>