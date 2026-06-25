<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';
?>

<div class="container mt-4">

    <!-- Welcome -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body">

            <h2 class="fw-bold text-primary">
                Selamat Datang,
                <?= isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'User'; ?>
            </h2>

            <p class="text-muted mb-0">
                Selamat berbelanja di DejaVu Milkshake.
            </p>

        </div>
    </div>

    <!-- Banner -->
    <div class="card shadow border-0 mb-4">

        <img
            src="<?= BASEURL ?>/assets/images/user-banner.jpg"
            class="img-fluid rounded"
            alt="Banner User"
            onerror="this.src='https://via.placeholder.com/1200x350?text=DejaVu+Milkshake';">

    </div>

    <!-- Menu -->
    <div class="row">

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h5>Produk</h5>

                    <p class="text-muted">
                        Lihat daftar produk milkshake.
                    </p>

                    <a
                        href="<?= BASEURL ?>/product"
                        class="btn btn-primary w-100">

                        Lihat Produk

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h5>Keranjang</h5>

                    <p class="text-muted">
                        Lihat produk yang akan dibeli.
                    </p>

                    <a
                        href="<?= BASEURL ?>/cart"
                        class="btn btn-success w-100">

                        Keranjang

                    </a>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card shadow-sm h-100">

                <div class="card-body text-center">

                    <h5>Profil</h5>

                    <p class="text-muted">
                        Kelola data akun Anda.
                    </p>

                    <a
                        href="<?= BASEURL ?>/user/profile"
                        class="btn btn-info text-white w-100">

                        Profil

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Logout -->
    <div class="text-center mt-4 mb-5">

        <a
            href="<?= BASEURL ?>/auth/logout"
            class="btn btn-danger">

            Logout

        </a>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>