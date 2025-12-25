<?php

class PemainService {
    private $pemain; // DAO/Repository

    public function __construct(Pemain $pemain) {
        $this->pemain = $pemain;
    }

    public function getAll() {
        $stmt = $this->pemain->getAll();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id) {
        $this->pemain->id = $id;
        return $this->pemain->getById();
    }

    public function create(array $input) {
        $this->validateRequired($input, ['namaPemain', 'posisi', 'nomorPunggung']);
        $input = $this->sanitize($input);
        $this->pemain->namaPemain = $input['namaPemain'];
        $this->pemain->posisi = $input['posisi'];
        $this->pemain->nomorPunggung = $input['nomorPunggung'];
        $this->pemain->usia = $input['usia'] ?? null;
        $this->pemain->status = $input['status'] ?? null;

        if ($this->pemain->create()) {
            $createdData = [
                'id' => $this->pemain->id,
                'namaPemain' => $this->pemain->namaPemain,
                'posisi' => $this->pemain->posisi,
                'nomorPunggung' => $this->pemain->nomorPunggung,
                'usia' => $this->pemain->usia,
                'status' => $this->pemain->status
            ];
            $this->notifyRealTime('pemain_updated', ['action' => 'create', 'data' => $createdData]);
            return $createdData;
        }

        throw new Exception('Gagal menambahkan pemain');
    }

    public function update(int $id, array $input) {
        $this->validateRequired($input, ['namaPemain', 'posisi', 'nomorPunggung']);
        $input = $this->sanitize($input);

        $this->pemain->id = $id;
        $this->pemain->namaPemain = $input['namaPemain'];
        $this->pemain->posisi = $input['posisi'];
        $this->pemain->nomorPunggung = $input['nomorPunggung'];
        $this->pemain->usia = $input['usia'] ?? null;
        $this->pemain->status = $input['status'] ?? null;

        if (!$this->pemain->update()) {
            throw new Exception('Gagal memperbarui data atau data tidak ditemukan');
        }

        $this->notifyRealTime('pemain_updated', ['action' => 'update', 'id' => $id]);
    }

    public function delete(int $id) {
        $this->pemain->id = $id;
        if (!$this->pemain->delete()) {
            throw new Exception('Gagal menghapus data atau data tidak ditemukan');
        }

        $this->notifyRealTime('pemain_updated', ['action' => 'delete', 'id' => $id]);
    }

    private function validateRequired(array $input, array $requiredFields): void {
        $missing = [];
        foreach ($requiredFields as $field) {
            if (!isset($input[$field]) || empty(trim($input[$field]))) {
                $missing[] = $field;
            }
        }
        if (!empty($missing)) {
            throw new Exception('Field wajib: ' . implode(', ', $missing));
        }
    }

    private function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
    }

    private function notifyRealTime(string $event, array $data): void {
        $payload = json_encode(['event' => $event, 'data' => $data]);

        $options = [
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/json\r\n" .
                    "Content-Length: " . strlen($payload) . "\r\n",
                'content' => $payload,
                'timeout' => 3.0,
                'ignore_errors' => true,
            ]
        ];

        $context = stream_context_create($options);
        @file_get_contents('http://localhost:3000/notify', false, $context);
    }
}
