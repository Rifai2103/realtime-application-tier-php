<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/controllers/Controller.php';
require_once __DIR__ . '/controllers/PemainController.php';

class App {

    public function __construct() {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = explode('/', trim($_GET['url'] ?? '', '/'));

        $controller = new PemainController();
        $id = $url[1] ?? null;

        switch ($method) {
            case 'GET':
                $controller->index();
                break;
            case 'POST':
                $controller->store();
                break;
            case 'PUT':
                $controller->update($id);
                break;
            case 'DELETE':
                $controller->destroy($id);
                break;
        }
    }
}
