<?php

class Profile extends Model
{
    /**
     * Ambil data user berdasarkan ID
     */
    public function getUser($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM users
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Update data profile user
     */
    public function update($data)
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET
                nama = ?,
                alamat = ?,
                no_hp = ?,
                foto = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['nama'],
            $data['alamat'],
            $data['no_hp'],
            $data['foto'],
            $data['id']
        ]);
    }

    /**
     * Ambil semua user + statistik transaksi
     */
    public function getAllUsers()
    {
        $query = "
            SELECT
                u.*,
                COUNT(o.id) AS total_pesanan,
                COALESCE(SUM(o.total_harga), 0) AS total_belanja
            FROM users u
            LEFT JOIN orders o ON u.id = o.user_id
            WHERE u.role = 'user'
            GROUP BY u.id
            ORDER BY u.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Hitung total customer (user biasa)
     */
    public function countCustomers()
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total
            FROM users
            WHERE role = 'user'
        ");

        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}