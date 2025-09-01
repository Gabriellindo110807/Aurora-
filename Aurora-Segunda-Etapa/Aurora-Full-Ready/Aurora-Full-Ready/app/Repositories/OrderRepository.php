<?php
namespace App\Repositories;
use App\Core\DB;
class OrderRepository {
    public function create(int $userId, array $items, float $total): int {
        $pdo = DB::conn();
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (:uid, :total)");
            $stmt->execute([':uid' => $userId, ':total' => $total]);
            $orderId = (int)$pdo->lastInsertId();
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (:oid, :pid, :qty, :price)");
            foreach ($items as $it) {
                $stmtItem->execute([ ':oid' => $orderId, ':pid' => $it['product_id'], ':qty' => $it['quantity'], ':price' => $it['unit_price'] ]);
            }
            $pdo->commit();
            return $orderId;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
    public function historyByUser(int $userId): array {
        $pdo = DB::conn();
        $stmt = $pdo->prepare("SELECT o.id, o.created_at, o.total_amount,
               JSON_ARRAYAGG(JSON_OBJECT('product_id', oi.product_id, 'quantity', oi.quantity, 'unit_price', oi.unit_price)) as items
            FROM orders o
            JOIN order_items oi ON oi.order_id = o.id
            WHERE o.user_id = :uid
            GROUP BY o.id, o.created_at, o.total_amount
            ORDER BY o.created_at DESC
            LIMIT 200");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }
}
