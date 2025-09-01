<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Repositories\ReadErrorRepository;
class ErrorController extends Controller {
    public function log() {
        $payload = file_get_contents('php://input') ?: '';
        $data = json_decode($payload, true) ?: [];
        $repo = new ReadErrorRepository();
        $userId = (int)($_SESSION['user_id'] ?? 0) ?: null;
        $source = $data['source'] ?? 'unknown';
        $message = $data['message'] ?? 'Unknown error';
        $repo->log($userId, $source, $message, $payload);
        $this->json(['ok' => true]);
    }
}
