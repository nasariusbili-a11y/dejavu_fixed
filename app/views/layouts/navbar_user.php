<?php
$currentUrl = $_SERVER['REQUEST_URI'];

$cartCount = 0;

if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['qty'];
    }
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

    <div class="container">

        <a
            class="navbar-brand fw-bold"
            href="<?= BASEURL ?>/user/dashboard">

            🧋 Dejavu Milkshake

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarUser"
            aria-controls="navbarUser"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarUser">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a
                        class="nav-link <?= strpos($currentUrl, 'dashboard') !== false ? 'active fw-bold' : '' ?>"
                        href="<?= BASEURL ?>/user/dashboard">

                        <i class="fas fa-home me-1"></i>
                        Dashboard

                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= strpos($currentUrl, '/product') !== false ? 'active fw-bold' : '' ?>"
                        href="<?= BASEURL ?>/product">

                        <i class="fas fa-glass-whiskey me-1"></i>
                        Produk

                    </a>
                </li>

                <li class="nav-item">
                    <a
                        class="nav-link <?= strpos($currentUrl, '/cart') !== false ? 'active fw-bold' : '' ?>"
                        href="<?= BASEURL ?>/cart">

                        <i class="fas fa-shopping-cart me-1"></i>
                        Keranjang

                        <?php if ($cartCount > 0): ?>
                            <span class="badge bg-warning text-dark ms-1">
                                <?= $cartCount ?>
                            </span>
                        <?php endif; ?>

                    </a>
                </li>
				
                </li>

            </ul>

        </div>

    </div>

</nav>