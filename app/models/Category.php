<?php

class Category extends Model
{
    private $table = 'categories';

    /**
     * Ambil semua kategori
     */
    public function getAll()
    {
        $query = "
            SELECT *
            FROM {$this->table}
            ORDER BY nama_kategori ASC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil kategori berdasarkan ID
     */
    public function getById($id)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah kategori
     */
    public function create($data)
    {
        $query = "
            INSERT INTO {$this->table}
            (
                nama_kategori
            )
            VALUES
            (
                ?
            )
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['nama_kategori']
        ]);
    }

    /**
     * Update kategori
     */
    public function update($data)
    {
        $query = "
            UPDATE {$this->table}
            SET nama_kategori = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['nama_kategori'],
            $data['id']
        ]);
    }

    /**
     * Hapus kategori
     */
    public function delete($id)
    {
        $query = "
            DELETE FROM {$this->table}
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([$id]);
    }

    /**
     * Hitung jumlah kategori
     */
    public function countCategories()
    {
        $query = "
            SELECT COUNT(*) AS total
            FROM {$this->table}
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Cari kategori
     */
    public function search($keyword)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE nama_kategori LIKE ?
            ORDER BY nama_kategori ASC
        ";

        $stmt = $this->db->prepare($query);

        $stmt->execute([
            '%' . $keyword . '%'
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Cek apakah kategori digunakan produk
     */
    public function hasProducts($categoryId)
    {
        $query = "
            SELECT COUNT(*) AS total
            FROM products
            WHERE category_id = ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$categoryId]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'] > 0;
    }

    /**
     * Ambil kategori beserta jumlah produk
     */
    public function getCategoriesWithProductCount()
    {
        $query = "
            SELECT
                c.id,
                c.nama_kategori,
                COUNT(p.id) AS total_produk
            FROM categories c
            LEFT JOIN products p
                ON c.id = p.category_id
            GROUP BY c.id
            ORDER BY c.nama_kategori ASC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}