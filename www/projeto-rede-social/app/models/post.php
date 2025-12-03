<?php
require_once __DIR__ . '/../config/database.php';

class Post {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function createPost($usuarioId, $conteudo) {
        $stmt = $this->pdo->prepare("INSERT INTO posts (usuario_id, conteudo) VALUES (?, ?)");
        return $stmt->execute([$usuarioId, $conteudo]);
    }

    public function likePost($postId) {
        $stmt = $this->pdo->prepare("UPDATE posts SET curtidas = curtidas + 1 WHERE id = ?");
        return $stmt->execute([$postId]);
    }

    public function getFeed($meuId) {
        $sql = "SELECT 
                    p.id AS id,
                    p.conteudo,
                    p.curtidas,
                    p.data_criacao,
                    u.id AS usuario_id,
                    u.nome,
                    u.username,
                    u.foto
                FROM posts p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                WHERE p.usuario_id IN (
                    SELECT seguido_id
                    FROM seguidores
                    WHERE seguidor_id = ?
                    UNION
                    SELECT ?  
                )
                ORDER BY p.data_criacao DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$meuId, $meuId]);
        return $stmt->fetchAll();
    }
}
