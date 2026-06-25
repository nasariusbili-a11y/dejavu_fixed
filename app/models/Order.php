<?php

class Order extends Model
{
    /*
    |------------------------------------------
    | CREATE ORDER
    |------------------------------------------
    */
    public function createOrder($user_id, $total_harga, $metode_pembayaran)
    {
        $query = "
            INSERT INTO orders
            (user_id, total_harga, metode_pembayaran, status_pesanan, tanggal_pesanan)
            VALUES
            (?, ?, ?, 'Menunggu', NOW())
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$user_id, $total_harga, $metode_pembayaran]);

        return $this->db->lastInsertId();
    }

    /*
    |------------------------------------------
    | INSERT DETAIL ORDER
    |------------------------------------------
    */
    public function insertDetail($order_id, $product_id, $qty, $harga, $subtotal)
    {
        $query = "
            INSERT INTO order_details
            (order_id, product_id, qty, harga, subtotal)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$order_id, $product_id, $qty, $harga, $subtotal]);
    }

    /*
    |------------------------------------------
    | HISTORY USER
    |------------------------------------------
    */
    public function getHistory($user_id)
	{
    $query = "
        SELECT 
            id,
            user_id,
            total_harga,
            metode_pembayaran,
            status_pesanan,
            tanggal_pesanan
        FROM orders
        WHERE user_id = ?
        ORDER BY id DESC
    ";

    $stmt = $this->db->prepare($query);
    $stmt->execute([$user_id]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}

    /*
    |------------------------------------------
    | ORDER DETAIL
    |------------------------------------------
    */
    public function getOrderDetail($order_id)
    {
        $query = "
            SELECT od.*, p.nama_produk, p.gambar
            FROM order_details od
            JOIN products p ON od.product_id = p.id
            WHERE od.order_id = ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$order_id]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |------------------------------------------
    | GET ORDER BY ID
    |------------------------------------------
    */
    public function getOrderById($id)
    {
        $query = "
            SELECT o.*, u.nama, u.email
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
    |------------------------------------------
    | GET ALL ORDERS (ADMIN)
    |------------------------------------------
    */
    public function getAllOrders()
    {
        $query = "
            SELECT o.*, u.nama
            FROM orders o
            JOIN users u ON o.user_id = u.id
            ORDER BY o.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |------------------------------------------
    | UPDATE STATUS
    |------------------------------------------
    */
    public function updateStatus($id, $status)
    {
        $query = "
            UPDATE orders
            SET status_pesanan = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$status, $id]);
    }

    /*
    |------------------------------------------
    | COUNT ORDERS 
    |------------------------------------------
    */
    public function countOrders()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total FROM orders");
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    /*
    |------------------------------------------
    | TOTAL REVENUE 
    |------------------------------------------
    */
    public function getTotalRevenue()
	{
    $stmt = $this->db->prepare("
        SELECT COALESCE(SUM(od.subtotal),0) AS total
        FROM order_details od
        JOIN orders o ON od.order_id = o.id
        WHERE o.status_pesanan != 'Dibatalkan'
    ");

    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
	}

    /*
    |------------------------------------------
    | SALES SUMMARY
    |------------------------------------------
    */
    public function getSalesSummary()
	{
    $query = "
        SELECT 
            COUNT(*) AS total_transaksi,
            COALESCE(SUM(total_harga),0) AS total_penjualan
        FROM orders
    ";

    $stmt = $this->db->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
	}
	
	/*
	|------------------------------------------
	| LATEST ORDERS (UNTUK DASHBOARD)
	|------------------------------------------
	*/
	public function getLatestOrders($limit = 5)
	{
    $query = "
        SELECT o.*, u.nama
        FROM orders o
        JOIN users u ON o.user_id = u.id
        ORDER BY o.id DESC
        LIMIT ?
    ";

    $stmt = $this->db->prepare($query);
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
}