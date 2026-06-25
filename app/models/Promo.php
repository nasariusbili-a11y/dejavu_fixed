<?php

class Promo extends Model
{
    private $table = 'promos';

    /*
    |--------------------------------------------------------------------------
    | Ambil Semua Promo
    |--------------------------------------------------------------------------
    */
    public function getAll()
    {
        $query = "
            SELECT
                p.*,
                pr.nama_produk
            FROM {$this->table} p
            LEFT JOIN products pr
                ON p.product_id = pr.id
            ORDER BY p.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Ambil Promo Berdasarkan ID
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Tambah Promo
    |--------------------------------------------------------------------------
    */
    public function insert($data)
    {
        $query = "
            INSERT INTO {$this->table}
            (
                product_id,
                nama_promo,
                jenis_diskon,
                nilai_diskon,
                tanggal_mulai,
                tanggal_selesai,
                status
            )
            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?
            )
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['product_id'],
            $data['nama_promo'],
            $data['jenis_diskon'],
            $data['nilai_diskon'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['status']
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Promo
    |--------------------------------------------------------------------------
    */
    public function update($id, $data)
    {
        $query = "
            UPDATE {$this->table}
            SET
                product_id      = ?,
                nama_promo      = ?,
                jenis_diskon    = ?,
                nilai_diskon    = ?,
                tanggal_mulai   = ?,
                tanggal_selesai = ?,
                status          = ?
            WHERE id = ?
        ";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            $data['product_id'],
            $data['nama_promo'],
            $data['jenis_diskon'],
            $data['nilai_diskon'],
            $data['tanggal_mulai'],
            $data['tanggal_selesai'],
            $data['status'],
            $id
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Promo
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Promo Aktif Hari Ini
    |--------------------------------------------------------------------------
    */
    public function getActivePromos()
    {
        $query = "
            SELECT
                p.*,
                pr.nama_produk
            FROM {$this->table} p
            LEFT JOIN products pr
                ON p.product_id = pr.id
            WHERE
                p.status = 'Aktif'
                AND CURDATE() BETWEEN p.tanggal_mulai
                AND p.tanggal_selesai
            ORDER BY p.id DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Promo Aktif Berdasarkan Produk
    |--------------------------------------------------------------------------
    */
    public function getPromoByProduct($product_id)
    {
        $query = "
            SELECT *
            FROM {$this->table}
            WHERE
                product_id = ?
                AND status = 'Aktif'
                AND CURDATE() BETWEEN tanggal_mulai
                AND tanggal_selesai
            LIMIT 1
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$product_id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Hitung Harga Setelah Diskon
    |--------------------------------------------------------------------------
    */
    public function hitungDiskon($harga, $promo)
    {
        if (empty($promo)) {
            return $harga;
        }

        $diskon = 0;

        if ($promo['jenis_diskon'] === 'Persen') {

            $diskon = ($harga * $promo['nilai_diskon']) / 100;

        } else {

            $diskon = $promo['nilai_diskon'];

        }

        $hargaFinal = $harga - $diskon;

        return ($hargaFinal < 0) ? 0 : $hargaFinal;
    }

    /*
    |--------------------------------------------------------------------------
    | Hitung Total Promo
    |--------------------------------------------------------------------------
    */
    public function countPromos()
    {
        $query = "
            SELECT COUNT(*) AS total
            FROM {$this->table}
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /*
    |--------------------------------------------------------------------------
    | Hitung Total Promo Aktif
    |--------------------------------------------------------------------------
    */
    public function countActivePromos()
    {
        $query = "
            SELECT COUNT(*) AS total
            FROM {$this->table}
            WHERE
                status = 'Aktif'
                AND CURDATE() BETWEEN tanggal_mulai
                AND tanggal_selesai
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}