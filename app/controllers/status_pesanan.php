<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';
?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Status Pesanan
        </h2>

        <a
            href="<?= BASEURL ?>/user/dashboard"
            class="btn btn-secondary">

            ← Dashboard

        </a>

    </div>

    <?php if(empty($data['orders'])): ?>

        <div class="alert alert-warning">

            Belum ada pesanan yang dibuat.

        </div>

        <a
            href="<?= BASEURL ?>/product"
            class="btn btn-primary">

            Mulai Belanja

        </a>

    <?php else: ?>

        <div class="row">

            <?php foreach($data['orders'] as $o): ?>

                <div class="col-md-6 mb-4">

                    <div class="card shadow border-0 h-100">

                        <div class="card-header bg-primary text-white">

                            <strong>
                                Pesanan #<?= $o['id'] ?>
                            </strong>

                        </div>

                        <div class="card-body">

                            <p>

                                <strong>Tanggal Pesanan :</strong>
                                <br>

                                <?= date(
                                    'd-m-Y H:i',
                                    strtotime($o['tanggal_pesanan'])
                                ) ?>

                            </p>

                            <p>

                                <strong>Total Pembayaran :</strong>
                                <br>

                                Rp <?= number_format(
                                    $o['total_harga'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>

                            </p>

                            <p>

                                <strong>Status Pesanan :</strong>

                                <br>

                                <?php
                                switch($o['status_pesanan'])
                                {
                                    case 'Menunggu':
                                        echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                                        break;

                                    case 'Diproses':
                                        echo '<span class="badge bg-info">Diproses</span>';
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
                                        echo '<span class="badge bg-secondary">'
                                            .$o['status_pesanan'].
                                            '</span>';
                                        break;
                                }
                                ?>

                            </p>

                        </div>

                        <div class="card-footer bg-white">

                            <a
                                href="<?= BASEURL ?>/order/detail/<?= $o['id'] ?>"
                                class="btn btn-info btn-sm">

                                Detail Pesanan

                            </a>

                            <?php if($o['status_pesanan'] == 'Menunggu'): ?>

                                <a
                                    href="<?= BASEURL ?>/order/cancel/<?= $o['id'] ?>"
                                    class="btn btn-danger btn-sm btn-cancel">

                                    Batalkan

                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</div>

<script>

document.querySelectorAll('.btn-cancel')
.forEach(function(button){

    button.addEventListener('click', function(e){

        e.preventDefault();

        let url = this.href;

        Swal.fire({

            title: 'Batalkan Pesanan?',
            text: 'Pesanan yang dibatalkan tidak dapat diproses kembali.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Tidak'

        }).then((result) => {

            if(result.isConfirmed)
            {
                window.location.href = url;
            }

        });

    });

});

</script>

<?php
require '../app/views/layouts/footer.php';
?>