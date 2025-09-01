<?php
namespace App\Repositories;
use App\Core\DB;
class ProductRepository {
    public function search(?string $q = null): array {
        $pdo = DB::conn();
        if ($q) {
            $stmt = $pdo->prepare("SELECT id, name, price, stock, sku FROM products WHERE name LIKE :q OR sku LIKE :q LIMIT 200");
            $stmt->execute([':q' => '%' . $q . '%']);
        } else {
            $stmt = $pdo->query("SELECT id, name, price, stock, sku FROM products LIMIT 200");
        }
        return $stmt->fetchAll();
    }
    public function findById(int $id): ?array {
        $pdo = DB::conn();
        $stmt = $pdo->prepare("SELECT id, name, price, stock, sku FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
