<?php require '../app/views/layouts/header.php'; ?>
<?php require '../app/views/layouts/navbar_admin.php'; ?>

<div class="container mt-4">

    <a href="<?= BASEURL ?>/promo" class="btn btn-outline-dark mb-3">
    ← Kembali
	</a>

    <h3>Edit Promo</h3>

    <form action="<?= BASEURL ?>/promo/update/<?= $promo['id']; ?>" method="POST">

        <div class="mb-3">
            <label>Nama Promo</label>
            <input type="text" name="nama_promo" class="form-control"
                   value="<?= $promo['nama_promo']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Produk</label>
            <select name="product_id" class="form-control">
                <?php foreach ($products as $p): ?>
                    <option value="<?= $p['id']; ?>"
                        <?= $p['id'] == $promo['product_id'] ? 'selected' : '' ?>>
                        <?= $p['nama_produk']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jenis Diskon</label>
            <select name="jenis_diskon" class="form-control">
                <option value="Persen" <?= $promo['jenis_diskon']=='Persen'?'selected':''; ?>>
                    Persen
                </option>
                <option value="Nominal" <?= $promo['jenis_diskon']=='Nominal'?'selected':''; ?>>
                    Nominal
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Nilai Diskon</label>
            <input type="number" name="nilai_diskon" class="form-control"
                   value="<?= $promo['nilai_diskon']; ?>">
        </div>

        <div class="mb-3">
            <label>Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" class="form-control"
                   value="<?= $promo['tanggal_mulai']; ?>">
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control"
                   value="<?= $promo['tanggal_selesai']; ?>">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Aktif" <?= $promo['status']=='Aktif'?'selected':''; ?>>
                    Aktif
                </option>
                <option value="Nonaktif" <?= $promo['status']=='Nonaktif'?'selected':''; ?>>
                    Nonaktif
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Update Promo
        </button>

    </form>

</div>

<?php require '../app/views/layouts/footer.php'; ?>