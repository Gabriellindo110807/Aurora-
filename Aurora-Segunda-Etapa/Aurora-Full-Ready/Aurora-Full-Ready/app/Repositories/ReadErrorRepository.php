<?php
namespace App\Repositories;
use App\Core\DB;
class ReadErrorRepository {
    public function log(?int $userId, string $source, string $message, ?string $raw = null): void {
        $pdo = DB::conn();
        $stmt = $pdo->prepare("INSERT INTO read_errors (user_id, source, message, raw_payload) VALUES (:uid, :src, :msg, :raw)");
        $stmt->execute([ ':uid' => $userId, ':src' => $source, ':msg' => $message, ':raw' => $raw ]);
    }
}
