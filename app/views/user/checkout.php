<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';

$cart  = $data['cart'] ?? [];
$total = $data['total'] ?? 0;
?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">Checkout Pesanan</h2>

        <a href="<?= BASEURL ?>/cart" class="btn btn-secondary">
            ← Kembali ke Keranjang
        </a>

    </div>

    <?php if (empty($cart)) : ?>

        <div class="alert alert-warning">
            Keranjang belanja masih kosong.
        </div>

        <a href="<?= BASEURL ?>/product" class="btn btn-primary">
            Lihat Produk
        </a>

    <?php else : ?>

        <div class="row">

            <!-- DETAIL -->
            <div class="col-md-8">

                <div class="card shadow">

                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Detail Pesanan</h5>
                    </div>

                    <div class="card-body">

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($cart as $item) : ?>

                                    <?php
                                    $subtotal = $item['harga'] * $item['qty'];
                                    ?>

                                    <tr>
                                        <td><?= htmlspecialchars($item['nama_produk']) ?></td>

                                        <td>
                                            Rp <?= number_format($item['harga'], 0, ',', '.') ?>
                                        </td>

                                        <td><?= (int)$item['qty'] ?></td>

                                        <td>
                                            Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- RINGKASAN -->
            <div class="col-md-4">

                <div class="card shadow">

                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Ringkasan Pembayaran</h5>
                    </div>

                    <div class="card-body">

                        <h3 class="text-success mb-3">
                            Rp <?= number_format($total, 0, ',', '.') ?>
                        </h3>

                        <!-- 🔥 FIX PENTING: pastikan cart ikut terkirim -->
                        <form action="<?= BASEURL ?>/order/process" method="POST">

                            <input type="hidden" name="total_harga" value="<?= $total ?>">

                            <div class="mb-3">

                                <label class="form-label">Metode Pembayaran</label>

                                <select name="metode_pembayaran" class="form-select" required>

                                    <option value="">-- Pilih Metode --</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>

                                </select>

                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                Bayar Sekarang
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

<?php require '../app/views/layouts/footer.php'; ?>