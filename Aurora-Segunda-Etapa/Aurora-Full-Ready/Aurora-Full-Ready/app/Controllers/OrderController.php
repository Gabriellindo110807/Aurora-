<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Repositories\OrderRepository;
class OrderController extends Controller {
    public function history() {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if (!$userId) { $this->redirect('/auth/login'); }
        $repo = new OrderRepository();
        $orders = $repo->historyByUser($userId);
        $this->view('order/history', ['orders' => $orders]);
    }
    public function checkout() {
        $userId = (int)($_SESSION['user_id'] ?? 0);
        if (!$userId) { $this->json(['ok'=>false,'error'=>'not_authenticated']); return; }
        $payload = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $items = $payload['items'] ?? [];
        $total = (float)($payload['total'] ?? 0);
        $repo = new OrderRepository();
        $orderId = $repo->create($userId, $items, $total);
        $this->json(['ok' => true, 'order_id' => $orderId]);
    }
}
