<?php
require '../app/views/layouts/header.php';
require '../app/views/layouts/navbar_user.php';

$user = $data['user'] ?? [];
$foto = !empty($user['foto']) ? $user['foto'] : 'default.png';
?>

<div class="container mt-4">

    <a href="<?= BASEURL ?>/user/dashboard" class="btn btn-secondary mb-3">
        ← Dashboard
    </a>

    <div class="card shadow-sm">

        <div class="card-header bg-primary text-white">
            <strong>Profil Saya</strong>
        </div>

        <div class="card-body">

            <form action="<?= BASEURL ?>/profile/updateProfile" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="foto_lama" value="<?= htmlspecialchars($foto) ?>">

                <!-- FOTO PROFILE -->
                <div class="text-center mb-4">

                    <img
                        src="<?= BASEURL ?>/uploads/profiles/<?= htmlspecialchars($foto) ?>"
                        width="150"
                        height="150"
                        class="rounded-circle border shadow-sm"
                        style="object-fit: cover;"
                        alt="Foto Profil">

                    <div class="mt-2 text-muted small">
                        Foto Profil
                    </div>

                </div>

                <!-- NAMA -->
                <label class="form-label">Nama</label>
                <input
                    type="text"
                    name="nama"
                    value="<?= htmlspecialchars($user['nama'] ?? '') ?>"
                    class="form-control mb-3"
                    required>

                <!-- ALAMAT -->
                <label class="form-label">Alamat</label>
                <textarea
                    name="alamat"
                    class="form-control mb-3"
                    rows="3"
                    required><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>

                <!-- NO HP -->
                <label class="form-label">No HP</label>
                <input
                    type="text"
                    name="no_hp"
                    value="<?= htmlspecialchars($user['no_hp'] ?? '') ?>"
                    class="form-control mb-3"
                    required>

                <!-- FOTO -->
                <label class="form-label">Ganti Foto Profil</label>
                <input
                    type="file"
                    name="foto"
                    class="form-control mb-4"
                    accept="image/*">

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary w-100">
                    💾 Simpan Profil
                </button>

            </form>

        </div>
    </div>
</div>

<?php
require '../app/views/layouts/footer.php';
?>