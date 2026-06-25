<?php

class Product extends Model
{
    private $table = 'products';

    /*
    |-----------------------------------------
    | AMBIL SEMUA PRODUK
    |-----------------------------------------
    */
    public function getAllProducts()
    {
        $query = "
            SELECT
                p.*,
                c.nama_kategori
            FROM products p
            LEFT JOIN categories c
                ON p.category_id = c.id
            ORDER BY p.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // FIX: normalisasi stok biar tidak NULL
        foreach ($result as &$r) {
            $r['stok'] = (int)($r['stok'] ?? $r['stock'] ?? 0);
        }

        return $result;
    }

    /*
    |-----------------------------------------
    | ALIAS
    |-----------------------------------------
    */
    public function getAll()
    {
        return $this->getAllProducts();
    }

    /*
    |-----------------------------------------
    | DETAIL
    |-----------------------------------------
    */
    public function getProductById($id)
    {
        $query = "SELECT * FROM products WHERE id = ?";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getById($id)
    {
        return $this->getProductById($id);
    }

    /*
    |-----------------------------------------
    | INSERT
    |-----------------------------------------
    */
    public function create($data)
    {
        $query = "
            INSERT INTO products
            (category_id, nama_produk, deskripsi, harga, stok, gambar)
            VALUES (?, ?, ?, ?, ?, ?)
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['category_id'],
            $data['nama_produk'],
            $data['deskripsi'],
            $data['harga'],
            $data['stok'],
            $data['gambar']
        ]);
    }

    public function insert($data)
    {
        return $this->create($data);
    }

    /*
    |-----------------------------------------
    | UPDATE
    |-----------------------------------------
    */
    public function update($data)
	{	
    $query = "
        UPDATE products
        SET 
            category_id = ?,
            nama_produk = ?,
            deskripsi = ?,
            harga = ?,
            stok = ?,
            gambar = ?
        WHERE id = ?
    ";

    $stmt = $this->db->prepare($query);

    return $stmt->execute([
        $data['category_id'],
        $data['nama_produk'],
        $data['deskripsi'],
        $data['harga'],
        $data['stok'],
        $data['gambar'],
        $data['id']
    ]);
	}

    /*
    |-----------------------------------------
    | DELETE
    |-----------------------------------------
    */
    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /*
    |-----------------------------------------
    | COUNT PRODUK (FIXED)
    |-----------------------------------------
    */
    public function countProducts()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM products");
        $stmt->execute();

        return (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
    }

    /*
    |-----------------------------------------
    | TOTAL STOK (FIXED + NULL SAFE)
    |-----------------------------------------
    */
    public function totalStock()
    {
        $stmt = $this->db->prepare("SELECT SUM(stok) AS total FROM products");
        $stmt->execute();

        return (int)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
    }

    /*
    |-----------------------------------------
    | REDUCE STOCK
    |-----------------------------------------
    */
    public function reduceStock($id, $qty)
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET stok = stok - ?
            WHERE id = ? AND stok >= ?
        ");

        return $stmt->execute([$qty, $id, $qty]);
    }

    /*
    |-----------------------------------------
    | ADD STOCK
    |-----------------------------------------
    */
    public function addStock($id, $qty)
    {
        $stmt = $this->db->prepare("
            UPDATE products
            SET stok = stok + ?
            WHERE id = ?
        ");

        return $stmt->execute([$qty, $id]);
    }

    /*
    |-----------------------------------------
    | SEARCH
    |-----------------------------------------
    */
    public function search($keyword)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM products
            WHERE nama_produk LIKE ?
            ORDER BY nama_produk ASC
        ");

        $stmt->execute(['%' . $keyword . '%']);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
	

    /*
    |-----------------------------------------
    | BY CATEGORY
    |-----------------------------------------
    */
    public function getByCategory($categoryId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM products
            WHERE category_id = ?
            ORDER BY nama_produk ASC
        ");

        $stmt->execute([$categoryId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}