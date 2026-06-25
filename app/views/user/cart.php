<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';
?>

<div class="container mt-4 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h2 class="fw-bold">
            🛒 Keranjang Belanja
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

    <hr>

    <?php if(empty($data['cart'])): ?>

        <div class="card shadow border-0">

            <div class="card-body text-center p-5">

                <h1>🛒</h1>

                <h4 class="mt-3">
                    Keranjang Belanja Masih Kosong
                </h4>

                <p class="text-muted">
                    Silakan pilih produk favorit Anda terlebih dahulu.
                </p>

                <a
                href="<?= BASEURL ?>/product"
                class="btn btn-primary">

                    Lihat Produk

                </a>

            </div>

        </div>

    <?php else: ?>

        <?php $total = 0; ?>

        <div class="card shadow border-0">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th width="120">
                                    Gambar
                                </th>

                                <th>
                                    Produk
                                </th>

                                <th width="150">
                                    Harga
                                </th>

                                <th width="180">
                                    Jumlah
                                </th>

                                <th width="180">
                                    Subtotal
                                </th>

                                <th width="120">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach($data['cart'] as $item): ?>

                            <?php
                            $subtotal =
                                $item['harga'] *
                                $item['qty'];

                            $total += $subtotal;

                            $gambar =
                                !empty($item['gambar'])
                                ? $item['gambar']
                                : 'default-product.jpg';
                            ?>

                            <tr>

                                <td>

                                    <img
                                    src="<?= BASEURL ?>/uploads/products/<?= $gambar ?>"
                                    class="img-fluid rounded"
                                    style="height:90px;object-fit:cover;">

                                </td>

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($item['nama_produk']) ?>
                                    </strong>

                                </td>

                                <td>

                                    Rp <?= number_format($item['harga'],0,',','.') ?>

                                </td>

                                <td>

                                    <form
                                    action="<?= BASEURL ?>/cart/update"
                                    method="POST">

                                        <input
                                        type="hidden"
                                        name="id"
                                        value="<?= $item['id'] ?>">

                                        <div class="input-group">

                                            <input
                                            type="number"
                                            name="qty"
                                            value="<?= $item['qty'] ?>"
                                            min="1"
                                            class="form-control"
                                            required>

                                            <button
                                            type="submit"
                                            class="btn btn-primary">

                                                Update

                                            </button>

                                        </div>

                                    </form>

                                </td>

                                <td>

                                    <strong>

                                        Rp <?= number_format($subtotal,0,',','.') ?>

                                    </strong>

                                </td>

                                <td>

                                    <a
                                    href="<?= BASEURL ?>/cart/remove/<?= $item['id'] ?>"
                                    class="btn btn-danger btn-sm btn-delete">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                        <tfoot>

                            <tr class="table-light">

                                <th colspan="4" class="text-end">

                                    Total Belanja

                                </th>

                                <th colspan="2">

                                    Rp <?= number_format($total,0,',','.') ?>

                                </th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            </div>

        </div>

        <div class="mt-4 d-flex flex-wrap gap-2">

            <a
            href="<?= BASEURL ?>/product"
            class="btn btn-info text-white">

                + Tambah Produk

            </a>

            <a
            href="<?= BASEURL ?>/cart/clear"
            class="btn btn-warning btn-clear">

                Kosongkan Keranjang

            </a>

            <a
            href="<?= BASEURL ?>/order/checkout"
            class="btn btn-success">

                Checkout

            </a>

        </div>

    <?php endif; ?>

</div>

<script>

document.querySelectorAll('.btn-delete')
.forEach(function(button){

    button.addEventListener('click', function(e){

        if(!confirm(
            'Yakin ingin menghapus produk ini?'
        ))
        {
            e.preventDefault();
        }

    });

});

const clearBtn =
document.querySelector('.btn-clear');

if(clearBtn)
{
    clearBtn.addEventListener(
        'click',
        function(e){

            if(
                !confirm(
                'Kosongkan seluruh keranjang?'
                )
            )
            {
                e.preventDefault();
            }

        }
    );
}

</script>

<?php
require '../app/views/layouts/footer.php';
?>