<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <meta
        name="description"
        content="Sistem Informasi Penjualan Online UMKM Dejavu Milkshake">

    <meta
        name="author"
        content="Dejavu Milkshake">

    <title>
        <?= isset($title) ? $title . ' | Dejavu Milkshake' : 'Dejavu Milkshake' ?>
    </title>

    <!-- Favicon -->
    <link
        rel="icon"
        type="image/png"
        href="<?= BASEURL ?>/assets/images/logo.png">

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- DataTables -->
    <link
        rel="stylesheet"
        href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    <!-- Custom CSS -->
    <link
        rel="stylesheet"
        href="<?= BASEURL ?>/assets/css/style.css">

    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .card-header {
            font-weight: 600;
        }

        .navbar-brand {
            font-weight: bold;
        }

        .table th {
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .img-thumbnail {
            object-fit: cover;
        }

        footer {
            margin-top: 50px;
        }
    </style>

</head>

<body>

<!-- Flash Message -->

<?php if (isset($_SESSION['success'])) : ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '<?= addslashes($_SESSION['success']) ?>',
        timer: 2500,
        showConfirmButton: false
    });

});
</script>

<?php
unset($_SESSION['success']);
endif;
?>

<?php if (isset($_SESSION['error'])) : ?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: '<?= addslashes($_SESSION['error']) ?>'
    });

});
</script>

<?php
unset($_SESSION['error']);
endif;
?>

<!-- JQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {

    if ($('.datatable').length) {
        $('.datatable').DataTable({
            pageLength: 10,
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "›",
                    previous: "‹"
                },
                emptyTable: "Data tidak tersedia"
            }
        });
    }

});
</script>