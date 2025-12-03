<?php
session_start();
require_once __DIR__ . '/../models/post.php';
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../config/database.php';

class FeedController {
    private $postModel;
    private $userModel;
    private $pdo;

    public function __construct() {
        $this->postModel = new Post();
        $this->userModel = new User();

        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    private function requireLogin() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    private function usuarioJaCurtiu(int $postId, int $usuarioId): bool {
        $stmt = $this->pdo->prepare("
            SELECT 1 
            FROM curtidas 
            WHERE id_post = ? 
              AND id_usuario = ?
        ");
        $stmt->execute([$postId, $usuarioId]);
        return (bool)$stmt->fetch();
    }

    private function toggleCurtida(int $postId, int $usuarioId): void {
        if ($this->usuarioJaCurtiu($postId, $usuarioId)) {
            $stmt = $this->pdo->prepare("
                DELETE FROM curtidas 
                WHERE id_post = ? 
                  AND id_usuario = ?
            ");
            $stmt->execute([$postId, $usuarioId]);

            $stmt2 = $this->pdo->prepare("
                UPDATE posts 
                SET curtidas = GREATEST(curtidas - 1, 0)
                WHERE id = ?
            ");
            $stmt2->execute([$postId]);
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO curtidas (id_post, id_usuario) 
                VALUES (?, ?)
            ");
            $stmt->execute([$postId, $usuarioId]);

            $stmt2 = $this->pdo->prepare("
                UPDATE posts 
                SET curtidas = curtidas + 1
                WHERE id = ?
            ");
            $stmt2->execute([$postId]);
        }
    }

    public function index() {
        $this->requireLogin();
        $usuarioId = (int)$_SESSION['usuario_id'];
        $usuario   = $this->userModel->findById($usuarioId);
        $erro      = '';

        if (
            $_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['acao']) && $_POST['acao'] === 'curtir' &&
            isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
        ) {
            $postId = (int)($_POST['post_id'] ?? 0);

            if ($postId > 0) {
                $this->toggleCurtida($postId, $usuarioId);

                $stmt = $this->pdo->prepare("SELECT curtidas FROM posts WHERE id = ?");
                $stmt->execute([$postId]);
                $row = $stmt->fetch();
                $curtidas = $row ? (int)$row['curtidas'] : 0;
                $jaCurtiu = $this->usuarioJaCurtiu($postId, $usuarioId);

                header('Content-Type: application/json');
                echo json_encode([
                    'sucesso'   => true,
                    'curtidas'  => $curtidas,
                    'ja_curtiu' => $jaCurtiu
                ]);
                exit;
            }

            header('Content-Type: application/json');
            echo json_encode(['sucesso' => false]);
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['mensagem'])) {
                $conteudo = trim($_POST['mensagem']);
                if ($conteudo === '') {
                    $erro = 'O post não pode estar vazio.';
                } else {
                    $this->postModel->createPost($usuarioId, $conteudo);
                    header('Location: feed.php');
                    exit;
                }
            }
        }

        $posts = $this->postModel->getFeed($usuarioId);

        foreach ($posts as &$post) {
            $post['ja_curtiu'] = $this->usuarioJaCurtiu((int)$post['id'], $usuarioId);
        }
        unset($post);

        require __DIR__ . '/../../views/feed/feed.view.php';
    }
}
