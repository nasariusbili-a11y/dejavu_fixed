<?php
$orders = $data['orders'] ?? [];

$summary = $data['summary'] ?? [
    'total_transaksi' => 0,
    'total_penjualan' => 0
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan PDF Penjualan</title>

    <style>
        body { font-family: Arial; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }

        .summary {
            margin-bottom: 20px;
        }

        .summary p {
            margin: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #000;
        }

        th, td {
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }
    </style>

</head>

<body>

<h2>LAPORAN PENJUALAN DEJAVU MILKSHAKE</h2>

<div class="summary">

    <p>
        <strong>Total Transaksi:</strong>
        <?= $summary['total_transaksi'] ?>
    </p>

    <p>
        <strong>Total Pendapatan:</strong>
        Rp <?= number_format($summary['total_penjualan'], 0, ',', '.') ?>
    </p>

</div>

<table>

    <thead>
        <tr>
            <th>No</th>
            <th>ID Pesanan</th>
            <th>Pelanggan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>

        <?php $no = 1; foreach ($orders as $o): ?>

        <tr>
            <td><?= $no++ ?></td>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['nama']) ?></td>
            <td><?= $o['tanggal_pesanan'] ?></td>
            <td>Rp <?= number_format($o['total_harga'], 0, ',', '.') ?></td>
            <td><?= $o['status_pesanan'] ?></td>
        </tr>

        <?php endforeach; ?>

    </tbody>

</table>

</body>
</html>