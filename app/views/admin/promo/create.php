<?php require '../app/views/layouts/header.php'; ?>
<?php require '../app/views/layouts/navbar_admin.php'; ?>

<div class="container mt-4">

    <a href="<?= BASEURL ?>/promo" class="btn btn-outline-dark mb-3">
    ← Kembali
	</a>

    <h3>Tambah Promo</h3>

    <form action="<?= BASEURL ?>/promo/store" method="POST">

        <div class="mb-3">
            <label>Nama Promo</label>
            <input type="text" name="nama_promo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Produk</label>
            <select name="product_id" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id']; ?>">
                        <?= $p['nama_produk']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jenis Diskon</label>
            <select name="jenis_diskon" class="form-control" required>
                <option value="Persen">Persen (%)</option>
                <option value="Nominal">Nominal (Rp)</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai Diskon</label>
            <input type="number" name="nilai_diskon" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Promo
        </button>

    </form>

</div>

<?php require '../app/views/layouts/footer.php'; ?>