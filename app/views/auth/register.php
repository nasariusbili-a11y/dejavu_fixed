<?php
require '../app/views/layouts/header.php';
?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow border-0">

                <div class="card-body">

                    <h3 class="text-center mb-4">
                        Registrasi User
                    </h3>

                    <form action="<?= BASEURL ?>/auth/processRegister" method="POST">

                        <!-- NAMA -->
                        <label class="form-label">Nama Lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            placeholder="Nama Lengkap"
                            class="form-control mb-3"
                            required
                            autocomplete="name">

                        <!-- EMAIL -->
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            placeholder="Email"
                            class="form-control mb-3"
                            required
                            autocomplete="email">

                        <!-- PASSWORD -->
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            placeholder="Password"
                            class="form-control mb-3"
                            required
                            autocomplete="new-password"
                            minlength="6">

                        <!-- BUTTON -->
                        <button type="submit" class="btn btn-primary w-100">
                            Daftar
                        </button>

                    </form>

                    <!-- LINK LOGIN -->
                    <div class="text-center mt-3">
                        <small>
                            Sudah punya akun?
                            <a href="<?= BASEURL ?>/auth/login">Login di sini</a>
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php
require '../app/views/layouts/footer.php';
?>