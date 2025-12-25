<?php
class Pemain {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findAll() {
        $stmt = $this->conn->prepare(
            "SELECT id_pemain AS id, nama_pemain, posisi, nomor_punggung, usia, status
             FROM pemain ORDER BY id_pemain DESC"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare(
            "INSERT INTO pemain (nama_pemain, posisi, nomor_punggung, usia, status)
             VALUES (?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $data['nama_pemain'],
            $data['posisi'],
            $data['nomor_punggung'],
            $data['usia'],
            $data['status']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE pemain
             SET nama_pemain=?, posisi=?, nomor_punggung=?, usia=?, status=?
             WHERE id_pemain=?"
        );
        return $stmt->execute([
            $data['nama_pemain'],
            $data['posisi'],
            $data['nomor_punggung'],
            $data['usia'],
            $data['status'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare(
            "DELETE FROM pemain WHERE id_pemain=?"
        );
        return $stmt->execute([$id]);
    }
}
