
<?php

require_once __DIR__ . '/../config/database.php';

class Inventaris {

    // Property
    private $conn;

    // Constructor
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Method 1: Mengambil semua data barang
    public function getSemuaBarang() {
        $query = "SELECT * FROM barang ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method 2: Menghitung jumlah barang
    public function getJumlahBarang() {
        $query = "SELECT COUNT(*) AS total FROM barang";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $hasil = $stmt->fetch(PDO::FETCH_ASSOC);

        return $hasil['total'];
    }

    // Method 3: Mengambil barang dengan stok menipis
    public function getBarangStokMenipis() {
        $query = "SELECT * FROM barang
                  WHERE stok <= stok_minimum
                  ORDER BY stok ASC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method 4: Menambahkan barang baru
    public function tambahBarang($kode, $nama, $kategori, $stok, $stokMinimum, $kondisi) {

        $query = "INSERT INTO barang
                  (kode_barang, nama_barang, kategori, stok, stok_minimum, kondisi)
                  VALUES
                  (:kode, :nama, :kategori, :stok, :stok_minimum, :kondisi)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':kode' => $kode,
            ':nama' => $nama,
            ':kategori' => $kategori,
            ':stok' => $stok,
            ':stok_minimum' => $stokMinimum,
            ':kondisi' => $kondisi
        ]);
    }

    // Method 5: Mengambil barang berdasarkan ID
    public function getBarangById($id) {

        $query = "SELECT * FROM barang WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Method 6: Memperbarui data barang
    public function editBarang($id, $kode, $nama, $kategori, $stok, $stokMinimum, $kondisi) {

        $query = "UPDATE barang SET
                    kode_barang = :kode,
                    nama_barang = :nama,
                    kategori = :kategori,
                    stok = :stok,
                    stok_minimum = :stok_minimum,
                    kondisi = :kondisi
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id,
            ':kode' => $kode,
            ':nama' => $nama,
            ':kategori' => $kategori,
            ':stok' => $stok,
            ':stok_minimum' => $stokMinimum,
            ':kondisi' => $kondisi
        ]);
    }

    // Method 7: Menghapus barang
    public function hapusBarang($id) {

        $query = "DELETE FROM barang WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            ':id' => $id
        ]);
    }

public function tambahTransaksi($barangId, $jenis, $jumlah, $keterangan) {

    try {

        $this->conn->beginTransaction();

        // Mengambil data stok barang
        $query = "SELECT stok FROM barang WHERE id = ? FOR UPDATE";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$barangId]);

        $barang = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$barang) {
            throw new Exception("Barang tidak ditemukan.");
        }

        $stokSekarang = (int) $barang['stok'];
        $jumlah = (int) $jumlah;

        if ($jumlah <= 0) {
            throw new Exception("Jumlah transaksi harus lebih dari 0.");
        }

        // Menentukan perubahan stok
        switch ($jenis) {

            case 'masuk':
                $stokBaru = $stokSekarang + $jumlah;
                break;

            case 'keluar':
                if ($jumlah > $stokSekarang) {
                    throw new Exception("Stok tidak mencukupi.");
                }

                $stokBaru = $stokSekarang - $jumlah;
                break;

            default:
                throw new Exception("Jenis transaksi tidak valid.");
        }

        // Memperbarui stok barang
        $query = "UPDATE barang SET stok = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$stokBaru, $barangId]);

        // Menyimpan riwayat transaksi
        $query = "INSERT INTO transaksi
                  (barang_id, jenis, jumlah, keterangan)
                  VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            $barangId,
            $jenis,
            $jumlah,
            $keterangan
        ]);

        $this->conn->commit();

        return true;

    } catch (Exception $e) {

        $this->conn->rollBack();
        throw $e;

    }
}

public function getSemuaTransaksi() {

    $query = "SELECT 
                transaksi.id,
                barang.kode_barang,
                barang.nama_barang,
                transaksi.jenis,
                transaksi.jumlah,
                transaksi.keterangan,
                transaksi.tanggal_transaksi
              FROM transaksi
              INNER JOIN barang
              ON transaksi.barang_id = barang.id
              ORDER BY transaksi.id DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
