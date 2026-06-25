<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentUrl = $_SERVER['REQUEST_URI'];

// ambil data session dengan aman (INI FIX UTAMA)
$user = $_SESSION['user'] ?? null;

$role = $user['role'] ?? '';
$nama = $user['name'] ?? 'Admin';

// helper active menu
function activeMenu($key)
{
    return str_contains($_SERVER['REQUEST_URI'], $key)
        ? 'active fw-bold text-warning'
        : '';
}

// SECURITY CHECK (AMAN untuk VIEW)
if (!$user || $role !== 'admin') {
    echo "<script>
        alert('Akses ditolak! Login sebagai admin terlebih dahulu.');
        window.location='" . BASEURL . "/auth';
    </script>";
    exit;
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">

    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand fw-bold" href="<?= BASEURL ?>/admin/dashboard">
            ⚙️ Dejavu Milkshake Admin
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse" id="adminMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a class="nav-link <?= activeMenu('admin/dashboard') ?>"
                       href="<?= BASEURL ?>/admin/dashboard">
                        🏠 Dashboard
                    </a>
                </li>

                <!-- PRODUK -->
                <li class="nav-item">
					<a class="nav-link <?= activeMenu('product') ?>"
						href="<?= BASEURL ?>/product">
						🥤 Produk
					</a>
				</li>

                <!-- PROMO -->
                <li class="nav-item">
                    <a class="nav-link <?= activeMenu('/promo') ?>"
                       href="<?= BASEURL ?>/promo">
                        🏷 Promo
                    </a>
                </li>

                <!-- ORDER -->
                <li class="nav-item">
					<a class="nav-link <?= activeMenu('order') ?>"
						href="<?= BASEURL ?>/order">
						🛒 Pesanan
						</a>
				</li>


                    </ul>

                </li>

            </ul>

        </div>

    </div>

</nav>