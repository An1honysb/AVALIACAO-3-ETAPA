<?php
session_start();
require_once __DIR__ . '/../models/user.php';
require_once __DIR__ . '/../models/follow.php';

class SearchController {
    private $userModel;
    private $followModel;

    public function __construct() {
        $this->userModel = new User();
        $this->followModel = new Follow();
    }

    private function requireLogin() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index() {
        $this->requireLogin();

        $termo = trim($_GET['q'] ?? '');
        $resultados = [];
        $mensagem = '';

        if ($termo !== '') {
            $resultados = $this->userModel->searchUsers($termo, $_SESSION['usuario_id']);
            if (empty($resultados)) {
                $mensagem = 'Nenhum usuário encontrado.';
            }
        }

        require __DIR__ . '/../../views/search/search.view.php';
    }

    public function toggleFollow() {
        $this->requireLogin();

        $seguidoId = (int)($_POST['seguido_id'] ?? 0);
        if ($seguidoId <= 0) {
            header('Location: pesquisa.php');
            exit;
        }

        if ($this->followModel->isFollowing($_SESSION['usuario_id'], $seguidoId)) {
            $this->followModel->unfollow($_SESSION['usuario_id'], $seguidoId);
        } else {
            $this->followModel->follow($_SESSION['usuario_id'], $seguidoId);
        }

        $voltar = $_POST['voltar'] ?? 'pesquisa.php';
        header('Location: ' . $voltar);
        exit;
    }
}
