<?php

class Cart extends Model
{
    private $table = 'carts';

    /**
     * Ambil keranjang user
     */
    public function getUserCart($user_id)
    {
        $query = "
            SELECT
                c.id,
                c.user_id,
                c.product_id,
                c.qty,
                p.nama_produk,
                p.harga,
                p.stok,
                p.gambar,
                (c.qty * p.harga) AS subtotal
            FROM carts c
            INNER JOIN products p
                ON c.product_id = p.id
            WHERE c.user_id = ?
            ORDER BY c.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tambah produk ke keranjang
     */
    public function addCart($user_id, $product_id, $qty)
    {
        // Ambil data produk
        $produk = $this->db->prepare("
            SELECT *
            FROM products
            WHERE id = ?
        ");

        $produk->execute([$product_id]);

        $product = $produk->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return false;
        }

        // Cek stok
        if ($qty > $product['stok']) {
            return false;
        }

        // Cek produk sudah ada di cart
        $cek = $this->db->prepare("
            SELECT *
            FROM carts
            WHERE user_id = ?
            AND product_id = ?
        ");

        $cek->execute([
            $user_id,
            $product_id
        ]);

        $cart = $cek->fetch(PDO::FETCH_ASSOC);

        if ($cart) {

            $newQty = $cart['qty'] + $qty;

            if ($newQty > $product['stok']) {
                return false;
            }

            $update = $this->db->prepare("
                UPDATE carts
                SET qty = ?
                WHERE id = ?
            ");

            return $update->execute([
                $newQty,
                $cart['id']
            ]);
        }

        $insert = $this->db->prepare("
            INSERT INTO carts
            (
                user_id,
                product_id,
                qty
            )
            VALUES
            (
                ?, ?, ?
            )
        ");

        return $insert->execute([
            $user_id,
            $product_id,
            $qty
        ]);
    }

    /**
     * Update jumlah produk
     */
    public function updateQty($id, $qty)
    {
        if ($qty <= 0) {
            return false;
        }

        // Ambil cart
        $stmt = $this->db->prepare("
            SELECT c.*, p.stok
            FROM carts c
            JOIN products p
                ON c.product_id = p.id
            WHERE c.id = ?
        ");

        $stmt->execute([$id]);

        $cart = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cart) {
            return false;
        }

        if ($qty > $cart['stok']) {
            return false;
        }

        $update = $this->db->prepare("
            UPDATE carts
            SET qty = ?
            WHERE id = ?
        ");

        return $update->execute([
            $qty,
            $id
        ]);
    }

    /**
     * Hapus item cart
     */
    public function delete($id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM carts
            WHERE id = ?
        ");

        return $stmt->execute([$id]);
    }

    /**
     * Kosongkan keranjang user
     */
    public function clearCart($user_id)
    {
        $stmt = $this->db->prepare("
            DELETE FROM carts
            WHERE user_id = ?
        ");

        return $stmt->execute([$user_id]);
    }

    /**
     * Hitung total item dalam keranjang
     */
    public function countCart($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT SUM(qty) AS total
            FROM carts
            WHERE user_id = ?
        ");

        $stmt->execute([$user_id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'] ?? 0;
    }

    /**
     * Hitung total harga keranjang
     */
    public function getTotalCart($user_id)
    {
        $stmt = $this->db->prepare("
            SELECT
                SUM(c.qty * p.harga) AS total
            FROM carts c
            JOIN products p
                ON c.product_id = p.id
            WHERE c.user_id = ?
        ");

        $stmt->execute([$user_id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['total'] ?? 0;
    }

    /**
     * Ambil item cart berdasarkan ID
     */
    public function getCartById($id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM carts
            WHERE id = ?
        ");

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Ambil cart berdasarkan user dan produk
     */
    public function getCartByProduct($user_id, $product_id)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM carts
            WHERE user_id = ?
            AND product_id = ?
        ");

        $stmt->execute([
            $user_id,
            $product_id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}