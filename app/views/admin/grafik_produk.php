<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

$produkData = $data['produk'] ?? [];

$produk = [];
$total = [];
$totalTerjual = 0;

foreach ($produkData as $p)
{
    $produk[] = $p['nama_produk'];
    $total[] = (int)$p['total_terjual'];

    $totalTerjual += $p['total_terjual'];
}
?>

<div class="container-fluid mt-4">

    <!-- Header -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h2 class="fw-bold">
                        🏆 Produk Terlaris
                    </h2>

                    <p class="text-muted mb-0">
                        Statistik Produk Terlaris Dejavu Milkshake
                    </p>

                </div>

                <div>

                    <a href="<?= BASEURL ?>/admin/dashboard"
                       class="btn btn-secondary">

                        ← Dashboard

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- Statistik -->

    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h6 class="text-muted">

                        Jumlah Produk

                    </h6>

                    <h2>

                        <?= count($produkData) ?>

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow">

                <div class="card-body text-center">

                    <h6 class="text-muted">

                        Total Terjual

                    </h6>

                    <h2>

                        <?= number_format($totalTerjual) ?>

                    </h2>

                </div>

            </div>

        </div>

    </div>

    <?php if(!empty($produkData)): ?>

    <!-- Grafik -->

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">

            Grafik Produk Terlaris

        </div>

        <div class="card-body">

            <div style="height:450px">

                <canvas id="produkChart"></canvas>

            </div>

        </div>

    </div>

    <!-- Tabel -->

    <div class="card shadow">

        <div class="card-header">

            Detail Produk Terlaris

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Total Terjual</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php
                        $no = 1;
                        foreach($produkData as $p):
                        ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>

                                <?= htmlspecialchars(
                                    $p['nama_produk']
                                ) ?>

                            </td>

                            <td>

                                <?= number_format(
                                    $p['total_terjual']
                                ) ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <?php else: ?>

        <div class="alert alert-warning text-center">

            Belum ada data produk terlaris.

        </div>

    <?php endif; ?>

</div>

<?php if(!empty($produkData)): ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const produk =
<?= json_encode($produk); ?>;

const total =
<?= json_encode($total); ?>;

new Chart(
    document.getElementById('produkChart'),
    {
        type: 'pie',

        data: {

            labels: produk,

            datasets: [{

                label: 'Total Terjual',

                data: total,

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: 'bottom'

                },

                tooltip: {

                    callbacks: {

                        label: function(context)
                        {
                            return context.label +
                            ' : ' +
                            Number(context.raw)
                            .toLocaleString('id-ID') +
                            ' terjual';
                        }

                    }

                }

            }

        }

    }
);

</script>

<?php endif; ?>

<?php
require '../app/views/layouts/footer.php';
?>