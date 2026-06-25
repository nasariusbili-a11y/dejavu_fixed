<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';

$keyword = $_GET['keyword'] ?? '';
?>

<div class="container mt-4">

    <!-- Alert -->
    <?php if(isset($_SESSION['success'])) : ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= htmlspecialchars($_SESSION['success']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if(isset($_SESSION['error'])) : ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?= htmlspecialchars($_SESSION['error']) ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <!-- Navigation -->

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <a
                href="<?= BASEURL ?>/user/dashboard"
                class="btn btn-secondary">

                ← Dashboard

            </a>

        </div>

        <div>

            <a
                href="<?= BASEURL ?>/cart"
                class="btn btn-success">

                🛒 Keranjang
                (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>)

            </a>

            <a
                href="<?= BASEURL ?>/user/orders"
                class="btn btn-info text-white">

                📋 Riwayat Pesanan

            </a>

        </div>

    </div>

    <!-- Banner -->

    <div class="card shadow border-0 mb-4">

        <img
            src="<?= BASEURL ?>/assets/images/posters/user-banner.jpg"
            alt="Banner User"
            class="card-img-top"
            style="height:300px;object-fit:cover;"
            onerror="this.src='https://via.placeholder.com/1200x300?text=DejaVu+Milkshake';">

        <div class="card-body text-center">

            <h1 class="fw-bold">

                DejaVu Milkshake

            </h1>

            <p class="text-muted">

                Segarkan Harimu Dengan Milkshake Favorit

            </p>

        </div>

    </div>

    <!-- Header -->

    <div class="row mb-3">

        <div class="col-md-6">

            <h2>

                Daftar Produk

            </h2>

        </div>

        <div class="col-md-6">

            <form method="GET">

                <input
                    type="text"
                    name="keyword"
                    value="<?= htmlspecialchars($keyword) ?>"
                    class="form-control"
                    placeholder="Cari produk...">

            </form>

        </div>

    </div>

    <!-- Total Produk -->

    <div class="mb-3">

        <span class="badge bg-primary fs-6">

            Total Produk :
            <?= count($data['produk'] ?? []) ?>

        </span>

    </div>

    <!-- Produk -->

    <div class="row">

        <?php if(!empty($data['produk'])) : ?>

            <?php foreach($data['produk'] as $produk) : ?>

                <?php

                $gambar =
                    !empty($produk['gambar'])
                    ? $produk['gambar']
                    : 'default-product.jpg';

                ?>

                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="card shadow h-100 border-0">

                        <img
                            src="<?= BASEURL ?>/uploads/products/<?= htmlspecialchars($gambar) ?>"
                            alt="<?= htmlspecialchars($produk['nama_produk']) ?>"
                            class="card-img-top"
                            style="height:250px;object-fit:cover;"
                            onerror="this.src='<?= BASEURL ?>/assets/images/default-product.jpg'">

                        <div class="card-body">

                            <h5 class="fw-bold">

                                <?= htmlspecialchars($produk['nama_produk']) ?>

                            </h5>

                            <p class="text-muted">

                                <?= htmlspecialchars($produk['deskripsi'] ?? '-') ?>

                            </p>

                            <hr>

                            <?php

                            $harga =
                                $produk['harga'];

                            $hargaFinal =
                                $produk['promo'] ?? $harga;

                            ?>

                            <?php if($hargaFinal < $harga) : ?>

                                <h6>

                                    <del class="text-danger">

                                        Rp <?= number_format($harga,0,',','.') ?>

                                    </del>

                                </h6>

                                <h4 class="text-success">

                                    Rp <?= number_format($hargaFinal,0,',','.') ?>

                                </h4>

                            <?php else : ?>

                                <h4 class="text-primary">

                                    Rp <?= number_format($harga,0,',','.') ?>

                                </h4>

                            <?php endif; ?>

                            <?php if(($produk['stok'] ?? 0) > 10) : ?>

                                <span class="badge bg-success">

                                    Stok :
                                    <?= $produk['stok'] ?>

                                </span>

                            <?php elseif(($produk['stok'] ?? 0) > 0) : ?>

                                <span class="badge bg-warning text-dark">

                                    Stok Tersisa :
                                    <?= $produk['stok'] ?>

                                </span>

                            <?php else : ?>

                                <span class="badge bg-danger">

                                    Stok Habis

                                </span>

                            <?php endif; ?>

                        </div>

                        <div class="card-footer bg-white">

                            <?php if(($produk['stok'] ?? 0) > 0) : ?>

                                <form
                                    action="<?= BASEURL ?>/cart/add"
                                    method="POST">

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?= $produk['id'] ?>">

                                    <label class="form-label">

                                        Jumlah

                                    </label>

                                    <input
                                        type="number"
                                        name="qty"
                                        value="1"
                                        min="1"
                                        max="<?= $produk['stok'] ?>"
                                        class="form-control mb-3"
                                        required>

                                    <button
                                        type="submit"
                                        class="btn btn-primary w-100">

                                        🛒 Tambah ke Keranjang

                                    </button>

                                </form>

                            <?php else : ?>

                                <button
                                    class="btn btn-secondary w-100"
                                    disabled>

                                    Produk Habis

                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else : ?>

            <div class="col-12">

                <div class="alert alert-warning text-center">

                    Tidak ada produk yang tersedia.

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>