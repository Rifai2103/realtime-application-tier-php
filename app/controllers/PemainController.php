<?php
require_once __DIR__ . '/../models/Pemain.php';

class PemainController extends Controller {

    private $model;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->model = new Pemain($db);
    }

    public function index() {
        $this->json($this->model->findAll());
    }

    public function store() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$this->model->create($data)) {
            $this->error("Gagal menambah pemain");
        }
        $this->json(null, "Pemain ditambahkan");
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$this->model->update($id, $data)) {
            $this->error("Gagal update pemain");
        }
        $this->json(null, "Pemain diupdate");
    }

    public function destroy($id) {
        if (!$this->model->delete($id)) {
            $this->error("Gagal hapus pemain");
        }
        $this->json(null, "Pemain dihapus");
    }
}
