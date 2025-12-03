<?php
require_once __DIR__ . '/../config/database.php';

class Follow {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function isFollowing(int $seguidorId, int $seguidoId): bool {
        $stmt = $this->pdo->prepare("
            SELECT id 
            FROM seguidores 
            WHERE seguidor_id = ? 
              AND seguido_id  = ?
        ");
        $stmt->execute([$seguidorId, $seguidoId]);
        return (bool) $stmt->fetch();
    }

    public function follow(int $seguidorId, int $seguidoId): bool {
        if ($seguidorId === $seguidoId) {
            return false; 
        }

        if ($this->isFollowing($seguidorId, $seguidoId)) {
            return true; 
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO seguidores (seguidor_id, seguido_id)
            VALUES (?, ?)
        ");
        return $stmt->execute([$seguidorId, $seguidoId]);
    }

    public function unfollow(int $seguidorId, int $seguidoId): bool {
        $stmt = $this->pdo->prepare("
            DELETE FROM seguidores
            WHERE seguidor_id = ?
              AND seguido_id  = ?
        ");
        return $stmt->execute([$seguidorId, $seguidoId]);
    }

    public function getFollowing(int $seguidorId): array {
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.nome, u.username
            FROM seguidores s
            INNER JOIN usuarios u ON s.seguido_id = u.id
            WHERE s.seguidor_id = ?
            ORDER BY u.nome
        ");
        $stmt->execute([$seguidorId]);
        return $stmt->fetchAll();
    }

    public function getFollowers(int $seguidoId): array {
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.nome, u.username
            FROM seguidores s
            INNER JOIN usuarios u ON s.seguidor_id = u.id
            WHERE s.seguido_id = ?
            ORDER BY u.nome
        ");
        $stmt->execute([$seguidoId]);
        return $stmt->fetchAll();
    }
}
