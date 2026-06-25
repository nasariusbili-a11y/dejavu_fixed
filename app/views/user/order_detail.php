<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';

$order = $data['order'] ?? [];
$detail = $data['detail'] ?? [];
?>

<div class="container mt-4">

    <a href="<?= BASEURL ?>/user/riwayat_pesanan" class="btn btn-secondary mb-3">
        ← Riwayat Pesanan
    </a>

    <!-- INFORMASI PESANAN -->
    <div class="card shadow mb-4 border-0">

        <div class="card-header bg-primary text-white">
            <strong>Informasi Pesanan</strong>
        </div>

        <div class="card-body">

            <table class="table table-borderless">

                <tr>
                    <th width="250">ID Pesanan</th>
                    <td>#<?= htmlspecialchars($order['id'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Nama Customer</th>
                    <td><?= htmlspecialchars($order['nama'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($order['email'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Tanggal Pesanan</th>
                    <td>
                        <?= !empty($order['tanggal_pesanan'])
                            ? date('d-m-Y H:i', strtotime($order['tanggal_pesanan']))
                            : '-' ?>
                    </td>
                </tr>

                <tr>
                    <th>Metode Pembayaran</th>
                    <td><?= htmlspecialchars($order['metode_pembayaran'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Status</th>
                    <td>

                        <?php
                        $status = $order['status_pesanan'] ?? 'Menunggu';

                        switch ($status) {
                            case 'Menunggu':
                                echo '<span class="badge bg-secondary">Menunggu</span>';
                                break;
                            case 'Diproses':
                                echo '<span class="badge bg-warning text-dark">Diproses</span>';
                                break;
                            case 'Dikirim':
                                echo '<span class="badge bg-primary">Dikirim</span>';
                                break;
                            case 'Selesai':
                                echo '<span class="badge bg-success">Selesai</span>';
                                break;
                            case 'Dibatalkan':
                                echo '<span class="badge bg-danger">Dibatalkan</span>';
                                break;
                            default:
                                echo '<span class="badge bg-dark">Unknown</span>';
                                break;
                        }
                        ?>

                    </td>
                </tr>

            </table>

        </div>

    </div>

    <!-- DETAIL PRODUK -->
    <div class="card shadow border-0">

        <div class="card-header bg-dark text-white">
            <strong>Detail Produk</strong>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Gambar</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>

                </thead>

                <tbody>

                    <?php
                    $grandTotal = 0;
                    ?>

                    <?php if (!empty($detail)): ?>

                        <?php foreach ($detail as $item): ?>

                            <?php
                                $grandTotal += $item['subtotal'] ?? 0;
                                $gambar = $item['gambar'] ?? 'default.png';
                            ?>

                            <tr>

                                <!-- GAMBAR -->
                                <td width="120">
                                    <img
                                        src="<?= BASEURL ?>/uploads/products/<?= htmlspecialchars($gambar) ?>"
                                        width="80"
                                        height="80"
                                        class="img-thumbnail"
                                        style="object-fit:cover;">
                                </td>

                                <!-- PRODUK -->
                                <td><?= htmlspecialchars($item['nama_produk'] ?? '-') ?></td>

                                <!-- HARGA -->
                                <td>
                                    Rp <?= number_format($item['harga'] ?? 0, 0, ',', '.') ?>
                                </td>

                                <!-- QTY -->
                                <td><?= htmlspecialchars($item['qty'] ?? 0) ?></td>

                                <!-- SUBTOTAL -->
                                <td>
                                    Rp <?= number_format($item['subtotal'] ?? 0, 0, ',', '.') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <!-- GRAND TOTAL -->
                        <tr class="table-dark text-white">

                            <th colspan="4" class="text-end">
                                Total
                            </th>

                            <th>
                                Rp <?= number_format($grandTotal, 0, ',', '.') ?>
                            </th>

                        </tr>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada detail pesanan
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>