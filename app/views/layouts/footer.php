    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container text-center">

            <h6 class="mb-2">
                Dejavu Milkshake
            </h6>

            <p class="mb-1">
                Sistem Informasi Penjualan Online UMKM
            </p>

            <small>
                © <?= date('Y') ?> Dejavu Milkshake.
                All Rights Reserved.
            </small>

        </div>
    </footer>

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom JS -->
    <script src="<?= BASEURL ?>/assets/js/script.js"></script>

    <!-- DataTables Initialization -->
    <script>
    $(document).ready(function () {

        if ($('.datatable').length) {

            $('.datatable').DataTable({

                responsive: true,
                pageLength: 10,
                ordering: true,

                language: {

                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    emptyTable: "Tidak ada data tersedia",

                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "→",
                        previous: "←"
                    }

                }

            });

        }

    });
    </script>

    <!-- Flash Message Success -->
    <?php if (isset($_SESSION['success'])) : ?>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: <?= json_encode($_SESSION['success']) ?>,
            timer: 2500,
            showConfirmButton: false
        });

    });
    </script>

    <?php
    unset($_SESSION['success']);
    endif;
    ?>

    <!-- Flash Message Error -->
    <?php if (isset($_SESSION['error'])) : ?>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: <?= json_encode($_SESSION['error']) ?>,
            confirmButtonText: 'OK'
        });

    });
    </script>

    <?php
    unset($_SESSION['error']);
    endif;
    ?>

    <!-- Konfirmasi Hapus -->
    <script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.btn-delete').forEach(function (btn) {

            btn.addEventListener('click', function (e) {

                e.preventDefault();

                const url = this.href;

                Swal.fire({

                    title: 'Yakin ingin menghapus?',
                    text: 'Data yang dihapus tidak dapat dikembalikan.',
                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',

                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'

                }).then((result) => {

                    if (result.isConfirmed) {
                        window.location.href = url;
                    }

                });

            });

        });

    });
    </script>

</body>
</html>