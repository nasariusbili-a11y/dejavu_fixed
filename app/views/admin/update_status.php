<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

if (
    !isset($_SESSION['user']) ||
    $_SESSION['user']['role'] !== 'admin'
) {
    header('Location: ' . BASEURL);
    exit;
}

// AMBIL DATA AMAN
$order = $data['order'] ?? null;

if (!$order) {
    echo "<div class='container mt-4'>
            <div class='alert alert-danger'>
                Data pesanan tidak ditemukan
            </div>
          </div>";
    require '../app/views/layouts/footer.php';
    exit;
}

// AMANIN STATUS (INI FIX UTAMA KAMU)
$status = $order['status'] ?? '';
?>

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Update Status Pesanan</h4>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <strong>ID Pesanan :</strong>
                        #<?= htmlspecialchars($order['id'] ?? '-') ?>
                    </div>

                    <form action="<?= BASEURL ?>/order/updateStatus" method="POST" id="formStatus">

                        <input type="hidden" name="id" value="<?= htmlspecialchars($order['id'] ?? '') ?>">

                        <div class="mb-3">

                            <label class="form-label">Status Pesanan</label>

                            <select name="status" class="form-select" required>

                                <option value="">-- Pilih Status --</option>

                                <option value="Diproses" <?= ($status === 'Diproses') ? 'selected' : '' ?>>
                                    Diproses
                                </option>

                                <option value="Dikirim" <?= ($status === 'Dikirim') ? 'selected' : '' ?>>
                                    Dikirim
                                </option>

                                <option value="Selesai" <?= ($status === 'Selesai') ? 'selected' : '' ?>>
                                    Selesai
                                </option>

                                <option value="Dibatalkan" <?= ($status === 'Dibatalkan') ? 'selected' : '' ?>>
                                    Dibatalkan
                                </option>

                            </select>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="<?= BASEURL ?>/order/manage" class="btn btn-secondary">
                                ← Kembali
                            </a>

                            <button type="submit" class="btn btn-success">
                                Simpan Status
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('formStatus').addEventListener('submit', function(e){

    e.preventDefault();

    Swal.fire({
        title: 'Simpan Perubahan?',
        text: 'Status pesanan akan diperbarui',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if(result.isConfirmed) {
            this.submit();
        }
    });

});
</script>

<?php require '../app/views/layouts/footer.php'; ?>