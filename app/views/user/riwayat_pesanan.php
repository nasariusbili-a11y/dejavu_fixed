<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';
?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="fw-bold">
            Riwayat Pesanan
        </h2>

        <a
            href="<?= BASEURL ?>/user/dashboard"
            class="btn btn-secondary">

            ← Dashboard

        </a>

    </div>

    <?php if(isset($_SESSION['success'])): ?>

        <div class="alert alert-success alert-dismissible fade show">

            <?= $_SESSION['success']; ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>

        <div class="alert alert-danger alert-dismissible fade show">

            <?= $_SESSION['error']; ?>

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>

    <?php if(empty($data['orders'])): ?>

        <div class="card shadow">

            <div class="card-body text-center py-5">

                <h4>
                    Belum Ada Pesanan
                </h4>

                <p class="text-muted">

                    Anda belum pernah melakukan pemesanan.

                </p>

                <a
                    href="<?= BASEURL ?>/product"
                    class="btn btn-primary">

                    Mulai Belanja

                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">
                    Daftar Pesanan
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">

                            <tr>

                                <th width="80">ID</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th width="220">Aksi</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach($data['orders'] as $o): ?>

                            <tr>

                                <td>

                                    <strong>
                                        #<?= $o['id']; ?>
                                    </strong>

                                </td>

                                <td>

                                    <?= date(
                                        'd-m-Y H:i',
                                        strtotime($o['tanggal_pesanan'])
                                    ); ?>

                                </td>

                                <td>

                                    Rp <?= number_format(
                                        $o['total_harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </td>

                                <td>

                                    <?php
                                    $status = $o['status_pesanan'];

                                    if($status == 'Menunggu'){
                                        echo '<span class="badge bg-warning text-dark">Menunggu</span>';
                                    }
                                    elseif($status == 'Diproses'){
                                        echo '<span class="badge bg-info">Diproses</span>';
                                    }
                                    elseif($status == 'Dikirim'){
                                        echo '<span class="badge bg-primary">Dikirim</span>';
                                    }
                                    elseif($status == 'Selesai'){
                                        echo '<span class="badge bg-success">Selesai</span>';
                                    }
                                    elseif($status == 'Dibatalkan'){
                                        echo '<span class="badge bg-danger">Dibatalkan</span>';
                                    }
                                    else{
                                        echo '<span class="badge bg-secondary">'.$status.'</span>';
                                    }
                                    ?>

                                </td>

                                <td>

                                    <a
                                        href="<?= BASEURL ?>/order/detail/<?= $o['id']; ?>"
                                        class="btn btn-info btn-sm">

                                        Detail

                                    </a>

                                    <?php if($status == 'Menunggu'): ?>

                                        <a
                                            href="<?= BASEURL ?>/order/cancel/<?= $o['id']; ?>"
                                            class="btn btn-danger btn-sm btn-cancel">

                                            Batalkan

                                        </a>

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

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