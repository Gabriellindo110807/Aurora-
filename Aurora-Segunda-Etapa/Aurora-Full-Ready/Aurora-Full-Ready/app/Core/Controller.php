<?php
namespace App\Core;
class Controller {
    protected function view(string $path, array $data = []) {
        extract($data);
        $t = function(string $key, array $replace = []) {
            return \App\Core\Lang::get($key, $replace);
        };
        require __DIR__ . '/../Views/layouts/header.php';
        require __DIR__ . '/../Views/' . $path . '.php';
        require __DIR__ . '/../Views/layouts/footer.php';
    }
    protected function json($data) {
        header('Content-Type: application/json');
        echo json_encode($data);
    }
    protected function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
}
