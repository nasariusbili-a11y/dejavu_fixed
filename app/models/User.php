<?php

class User extends Model
{
    private $table = 'users';

    /**
     * Ambil semua user
     */
    public function getAllUsers()
    {
        $sql = "SELECT * FROM {$this->table}
                ORDER BY id DESC";

        return $this->resultSet($sql);
    }

    /**
     * Ambil user berdasarkan ID
     */
    public function getById($id)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE id = ?";

        return $this->single($sql, [$id]);
    }

    /**
     * Ambil user berdasarkan email
     */
    public function getByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table}
                WHERE email = ?";

        return $this->single($sql, [$email]);
    }

    /**
     * Cek email sudah digunakan atau belum
     */
    public function emailExists($email)
    {
        $sql = "SELECT id
                FROM {$this->table}
                WHERE email = ?";

        return $this->single($sql, [$email]);
    }

    /**
     * Registrasi user
     */
    public function register($data)
    {
        if ($this->emailExists($data['email'])) {
            return false;
        }

        $sql = "INSERT INTO {$this->table}
                (
                    nama,
                    email,
                    password,
                    alamat,
                    no_hp,
                    role
                )
                VALUES
                (
                    ?,?,?,?,?,?
                )";

        return $this->execute(
            $sql,
            [
                htmlspecialchars($data['nama']),
                strtolower(trim($data['email'])),
                password_hash(
                    $data['password'],
                    PASSWORD_DEFAULT
                ),
                htmlspecialchars($data['alamat']),
                htmlspecialchars($data['no_hp']),
                'user'
            ]
        );
    }

    /**
     * Login
     */
    public function login($email, $password)
    {
        $user = $this->getByEmail($email);

        if (!$user) {
            return false;
        }

        if (
            password_verify(
                $password,
                $user['password']
            )
        ) {
            return $user;
        }

        return false;
    }

    /**
     * Update profil
     */
    public function updateProfile($data)
	{
    $query = "
        UPDATE users
        SET nama = ?, foto = ?
        WHERE id = ?
    ";

    $stmt = $this->db->prepare($query);

    return $stmt->execute([
        $data['nama'],
        $data['foto'],
        $data['id']
    ]);
	}

    /**
     * Ubah password
     */
    public function updatePassword(
        $id,
        $password
    )
    {
        $sql = "UPDATE {$this->table}
                SET password = ?
                WHERE id = ?";

        return $this->execute(
            $sql,
            [
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                $id
            ]
        );
    }

    /**
     * Hapus user
     */
    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table}
                WHERE id = ?";

        return $this->execute(
            $sql,
            [$id]
        );
    }

    /**
     * Hitung jumlah user
     */
    public function countUsers()
	{
    $stmt = $this->db->prepare("
        SELECT COUNT(*) as total 
        FROM users 
        WHERE role = 'user'
    ");

    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
	}

    /**
     * Ambil semua pelanggan
     */
	 
    public function getCustomers()
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE role = 'user'
                ORDER BY id DESC";

        return $this->resultSet($sql);
    }

    /**
     * Ambil semua admin
     */
    public function getAdmins()
    {
        $sql = "SELECT *
                FROM {$this->table}
                WHERE role = 'admin'
                ORDER BY id DESC";

        return $this->resultSet($sql);
    }
}