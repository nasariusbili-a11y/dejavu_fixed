<?php

require_once __DIR__ . '/Database.php';

class Model
{
    protected $db;

    public function __construct()
    {
        try {

            $database = new Database();
            $this->db = $database->getConnection();

        } catch (Exception $e) {

            die(
                "Model Error : " .
                $e->getMessage()
            );

        }
    }

    /**
     * Menjalankan query SELECT
     */
    protected function query($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    /**
     * Mengambil satu data
     */
    protected function single($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mengambil banyak data
     */
    protected function resultSet($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Insert, Update, Delete
     */
    protected function execute($sql, $params = [])
    {
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    /**
     * Mengambil ID terakhir
     */
    protected function lastInsertId()
    {
        return $this->db->lastInsertId();
    }

    /**
     * Hitung jumlah data
     */
    protected function rowCount($sql, $params = [])
    {
        $stmt = $this->query($sql, $params);

        return $stmt->rowCount();
    }
}