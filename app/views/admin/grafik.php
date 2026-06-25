<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

$grafik = $data['grafik'] ?? [];

$namaBulan = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$bulan = [];
$total = [];
$totalPenjualan = 0;

foreach ($grafik as $row)
{
    $bulan[] = $namaBulan[$row['bulan']] ?? $row['bulan'];
    $total[] = (int)$row['total'];

    $totalPenjualan += $row['total'];
}
?>

<div class="container-fluid mt-4">

    <!-- Header -->

    <div class="card shadow border-0 mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h2 class="fw-bold">
                        📈 Grafik Penjualan
                    </h2>

                    <p class="text-muted mb-0">
                        Statistik Penjualan Dejavu Milkshake Per Bulan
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

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h6 class="text-muted">

                        Total Bulan Tercatat

                    </h6>

                    <h2>

                        <?= count($bulan) ?>

                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0">

                <div class="card-body text-center">

                    <h6 class="text-muted">

                        Total Penjualan

                    </h6>

                    <h4 class="text-success fw-bold">

                        Rp <?= number_format(
                            $totalPenjualan,
                            0,
                            ',',
                            '.'
                        ) ?>

                    </h4>

                </div>

            </div>

        </div>

    </div>

    <!-- Grafik -->

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            Grafik Penjualan Bulanan

        </div>

        <div class="card-body">

            <?php if(!empty($grafik)): ?>

                <canvas id="salesChart" height="100"></canvas>

            <?php else: ?>

                <div class="alert alert-warning text-center">

                    Belum ada data penjualan untuk ditampilkan.

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php if(!empty($grafik)): ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const bulan = <?= json_encode($bulan); ?>;
const total = <?= json_encode($total); ?>;

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: bulan,

        datasets: [{

            label: 'Total Penjualan (Rp)',

            data: total,

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: true

            },

            tooltip: {

                callbacks: {

                    label: function(context)
                    {
                        return 'Rp ' +
                        Number(context.raw)
                        .toLocaleString('id-ID');
                    }

                }

            }

        },

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    callback: function(value)
                    {
                        return 'Rp ' +
                        Number(value)
                        .toLocaleString('id-ID');
                    }

                }

            }

        }

    }

});

</script>

<?php endif; ?>

<?php
require '../app/views/layouts/footer.php';
?>