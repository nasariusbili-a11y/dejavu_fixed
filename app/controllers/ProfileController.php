<?php

class ProfileController extends Controller
{
    private $profileModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->profileModel = $this->model('Profile');
    }

    /**
     * Halaman profile user
     */
    public function index()
    {
        $userId = $_SESSION['user']['id'] ?? null;

        if (!$userId) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        $data['user'] = $this->profileModel->getUser($userId);

        $this->view('user/profile', $data);
    }

    /**
     * Update profile user (POST)
     */
    public function updateProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/profile');
            exit;
        }

        $id   = $_SESSION['user']['id'];
        $user = $this->profileModel->getUser($id);
        $foto = $user['foto'] ?? null;

        if (!empty($_FILES['foto']['name'])) {
            $fileName = $_FILES['foto']['name'];
            $tmpName  = $_FILES['foto']['tmp_name'];
            $ext      = pathinfo($fileName, PATHINFO_EXTENSION);
            $newName  = uniqid('profile_') . '.' . $ext;

            $uploadPath = dirname(__DIR__, 2) . '/public/uploads/profiles/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            move_uploaded_file($tmpName, $uploadPath . $newName);

            if (!empty($user['foto']) && file_exists($uploadPath . $user['foto'])) {
                unlink($uploadPath . $user['foto']);
            }

            $foto = $newName;
        }

        $data = [
            'id'     => $id,
            'nama'   => $_POST['nama'],
            'alamat' => $_POST['alamat'] ?? '',
            'no_hp'  => $_POST['no_hp'] ?? '',
            'foto'   => $foto
        ];

        $this->profileModel->update($data);

        $_SESSION['user']['nama'] = $_POST['nama'];
        $_SESSION['user']['foto'] = $foto;

        $_SESSION['success'] = 'Profil berhasil diperbarui';
        header('Location: ' . BASEURL . '/profile');
        exit;
    }

    /**
     * Update profile admin (POST)
     */
    public function updateAdmin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/admin/profile');
            exit;
        }

        $id    = $_SESSION['user']['id'];
        $user  = $this->profileModel->getUser($id);
        $foto  = $user['foto'] ?? null;
        $nama  = $_POST['nama'] ?? '';
        $email = $_POST['email'] ?? '';

        if (!empty($_FILES['foto']['name'])) {
            $fileName = $_FILES['foto']['name'];
            $tmpName  = $_FILES['foto']['tmp_name'];
            $ext      = pathinfo($fileName, PATHINFO_EXTENSION);
            $newName  = time() . '_' . uniqid() . '.' . $ext;

            $uploadPath = dirname(__DIR__, 2) . '/public/uploads/profiles/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            move_uploaded_file($tmpName, $uploadPath . $newName);

            if (!empty($user['foto']) && file_exists($uploadPath . $user['foto'])) {
                unlink($uploadPath . $user['foto']);
            }

            $foto = $newName;
        }

        $data = [
            'id'     => $id,
            'nama'   => $nama,
            'alamat' => $_POST['alamat'] ?? '',
            'no_hp'  => $_POST['no_hp'] ?? '',
            'foto'   => $foto
        ];

        $this->profileModel->update($data);

        // update email terpisah jika ada
        if ($email) {
            $userModel = $this->model('User');
            $db = $userModel->db ?? null;
            if ($db) {
                $stmt = $db->prepare("UPDATE users SET email=? WHERE id=?");
                $stmt->execute([$email, $id]);
            }
        }

        $_SESSION['user']['nama']  = $nama;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['foto']  = $foto;

        $_SESSION['success'] = 'Profil admin berhasil diperbarui';
        header('Location: ' . BASEURL . '/admin/profile');
        exit;
    }
}
