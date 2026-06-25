<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | Dejavu Milkshake</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            min-height:100vh;
        }

        .navbar-brand{
            font-weight:bold;
            color:#dc3545 !important;
        }

        .login-card{
            border:none;
            border-radius:20px;
            overflow:hidden;
        }

        .poster{
            width:100%;
            height:100%;
            min-height:600px;
            object-fit:cover;
        }

        .admin-title{
            color:#dc3545;
            font-weight:bold;
        }

        .btn-admin{
            background:#dc3545;
            border:none;
        }

        .btn-admin:hover{
            background:#bb2d3b;
        }

        .input-group-text{
            cursor:pointer;
        }

        @media(max-width:768px){
            .poster{
                min-height:250px;
            }
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">

    <div class="container">

        <a href="<?= BASEURL ?>" class="navbar-brand">
            Dejavu Milkshake Admin
        </a>

        <a href="<?= BASEURL ?>" class="btn btn-outline-primary">
            <i class="fas fa-user"></i> Login User
        </a>

    </div>

</nav>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="card login-card shadow-lg">

                <div class="row g-0">

                    <div class="col-md-6">

                        <img
                            src="<?= BASEURL ?>/assets/images/admin-login-poster.jpg"
                            alt="Admin Login"
                            class="poster"
                            onerror="this.src='https://via.placeholder.com/600x800?text=Admin+Login';">

                    </div>

                    <div class="col-md-6">

                        <div class="p-5">

                            <h2 class="admin-title mb-2">
                                Login Administrator
                            </h2>

                            <p class="text-muted mb-4">
                                Masuk ke Dashboard Administrator Dejavu Milkshake.
                            </p>

                            <!-- 🔥 FIX UTAMA DI SINI -->
                            <form action="<?= BASEURL ?>/auth/processLogin" method="POST">

                                <div class="mb-3">

                                    <label class="form-label">Email Admin</label>

                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Masukkan Email Admin"
                                        required>

                                </div>

                                <div class="mb-4">

                                    <label class="form-label">Password</label>

                                    <div class="input-group">

                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            class="form-control"
                                            placeholder="Masukkan Password"
                                            required>

                                        <span class="input-group-text" onclick="togglePassword()">
                                            <i id="eyeIcon" class="fas fa-eye"></i>
                                        </span>

                                    </div>

                                </div>

                                <button type="submit" class="btn btn-admin text-white w-100">
                                    <i class="fas fa-sign-in-alt"></i> Login Admin
                                </button>

                            </form>

                            <hr>

                            <div class="text-center">

                                <a href="<?= BASEURL ?>" class="btn btn-outline-secondary">
                                    ← Kembali ke Login User
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function togglePassword()
{
    let password = document.getElementById('password');
    let eye = document.getElementById('eyeIcon');

    if(password.type === 'password')
    {
        password.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
    }
    else
    {
        password.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
    }
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['error'])) : ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Gagal',
    text: '<?= $_SESSION['error']; ?>'
});
</script>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['success'])) : ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $_SESSION['success']; ?>'
});
</script>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

</body>

</html>