<?php
namespace App\Repositories;
use App\Core\DB;
class UserRepository {
    public function findByEmail(string $email): ?array {
        $pdo = DB::conn();
        $stmt = $pdo->prepare('SELECT id, email, password_hash, name FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $r = $stmt->fetch();
        return $r ?: null;
    }
    public function create(string $email, string $passwordHash, string $name): int {
        $pdo = DB::conn();
        $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, name) VALUES (:email, :ph, :name)');
        $stmt->execute([':email' => $email, ':ph' => $passwordHash, ':name' => $name]);
        return (int)$pdo->lastInsertId();
    }
    public function findById(int $id): ?array {
        $pdo = DB::conn();
        $stmt = $pdo->prepare('SELECT id, email, name FROM users WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        return $r ?: null;
    }
}
