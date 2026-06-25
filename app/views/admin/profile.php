<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_admin.php';

// FIX: gunakan $user bukan $admin (data di-pass dari AdminController::profile())
$admin = $data['admin'] ?? $_SESSION['user'] ?? [];
$foto = !empty($admin['foto']) ? $admin['foto'] : 'default.png';
?>

<div class="container mt-4">

    <a href="<?= BASEURL ?>/admin/dashboard" class="btn btn-secondary mb-3">
        ← Dashboard Admin
    </a>

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <strong>Profil Admin</strong>
        </div>

        <div class="card-body">

            <form action="<?= BASEURL ?>/profile/updateAdmin" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($foto) ?>">

                <!-- FOTO PROFILE -->
                <div class="text-center mb-4">

                    <img
                        src="<?= BASEURL ?>/uploads/profiles/<?= htmlspecialchars($foto) ?>"
                        width="150"
                        height="150"
                        class="rounded-circle border shadow-sm"
                        style="object-fit: cover;"
                        alt="Foto Profil Admin">

                    <div class="mt-2 text-muted small">
                        Foto Profil Admin
                    </div>

                </div>

                <!-- NAMA -->
                <label class="form-label">Nama Admin</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= htmlspecialchars($admin['nama'] ?? '') ?>"
                    class="form-control mb-3"
                    required>

                <!-- EMAIL -->
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    value="<?= htmlspecialchars($admin['email'] ?? '') ?>"
                    class="form-control mb-3"
                    required>

                <!-- NO HP -->
                <label class="form-label">No HP</label>
                <input
                    type="text"
                    name="no_hp"
                    value="<?= htmlspecialchars($admin['no_hp'] ?? '') ?>"
                    class="form-control mb-3"
                    required>

                <!-- ALAMAT -->
                <label class="form-label">Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control mb-3"
                    rows="3"
                    required><?= htmlspecialchars($admin['alamat'] ?? '') ?></textarea>

                <!-- FOTO -->
                <label class="form-label">Ganti Foto Profil</label>
                <input
                    type="file"
                    name="foto"
                    class="form-control mb-4"
                    accept="image/*">

                <!-- BUTTON -->
                <button type="submit" class="btn btn-dark w-100">
                    💾 Simpan Profil Admin
                </button>

            </form>

        </div>
    </div>
</div>

<?php
require '../app/views/layouts/footer.php';
?>