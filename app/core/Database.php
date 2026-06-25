<?php

class Database
{
    private $host   = DB_HOST;
    private $dbname = DB_NAME;
    private $user   = DB_USER;
    private $pass   = DB_PASS;

    private $conn;
    private $stmt;

    public function __construct()
    {
        $this->connect();
    }

    /**
     * Membuat koneksi database
     */
    private function connect()
    {
        try {

            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";

            $this->conn = new PDO(
                $dsn,
                $this->user,
                $this->pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_PERSISTENT         => false
                ]
            );

        } catch (PDOException $e) {

            die(
                "<h3>Koneksi Database Gagal</h3>
                <p>" . $e->getMessage() . "</p>"
            );

        }
    }

    /**
     * Mengembalikan objek PDO
     */
    public function getConnection()
    {
        return $this->conn;
    }

    /**
     * Menyiapkan query
     */
    public function query($sql)
    {
        $this->stmt = $this->conn->prepare($sql);
    }

    /**
     * Binding parameter
     */
    public function bind($param, $value, $type = null)
    {
        if ($type === null) {

            switch (true) {

                case is_int($value):
                    $type = PDO::PARAM_INT;
                    break;

                case is_bool($value):
                    $type = PDO::PARAM_BOOL;
                    break;

                case is_null($value):
                    $type = PDO::PARAM_NULL;
                    break;

                default:
                    $type = PDO::PARAM_STR;
            }
        }

        $this->stmt->bindValue($param, $value, $type);
    }

    /**
     * Menjalankan query
     */
    public function execute()
    {
        return $this->stmt->execute();
    }

    /**
     * Mengambil semua data
     */
    public function resultSet()
    {
        $this->execute();
        return $this->stmt->fetchAll();
    }

    /**
     * Mengambil satu data
     */
    public function single()
    {
        $this->execute();
        return $this->stmt->fetch();
    }

    /**
     * Menghitung jumlah baris
     */
    public function rowCount()
    {
        return $this->stmt->rowCount();
    }

    /**
     * Mendapatkan ID terakhir
     */
    public function lastInsertId()
    {
        return $this->conn->lastInsertId();
    }

    /**
     * Mulai transaksi
     */
    public function beginTransaction()
    {
        return $this->conn->beginTransaction();
    }

    /**
     * Commit transaksi
     */
    public function commit()
    {
        return $this->conn->commit();
    }

    /**
     * Rollback transaksi
     */
    public function rollBack()
    {
        return $this->conn->rollBack();
    }

    /**
     * Menutup koneksi
     */
    public function closeConnection()
    {
        $this->stmt = null;
        $this->conn = null;
    }

    /**
     * Mengecek status koneksi
     */
    public function isConnected()
    {
        return $this->conn !== null;
    }
}