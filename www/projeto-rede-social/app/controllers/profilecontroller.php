<?php
session_start();
require_once __DIR__ . '/../models/user.php';

class ProfileController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php');
            exit;
        }
    }

    public function index()
    {
        $this->requireLogin();
        $erro = '';
        $sucesso = '';

        $usuario = $this->userModel->findById($_SESSION['usuario_id']);
        if (!$usuario) {
            header('Location: logout.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $novoNome = trim($_POST['nome'] ?? '');
            $novoUser = trim($_POST['usuario'] ?? '');
            $novaSenha = $_POST['senha'] ?? '';
            $confirmar = $_POST['confirmar_senha'] ?? '';

            if ($novoNome === '' || $novoUser === '') {
                $erro = 'Nome e usuário são obrigatórios.';
            } elseif ($novaSenha !== '' && strlen($novaSenha) < 6) {
                $erro = 'A nova senha deve ter pelo menos 6 caracteres.';
            } elseif ($novaSenha !== '' && $novaSenha !== $confirmar) {
                $erro = 'As senhas não coincidem.';
            } else {
                $fotoBlob = $usuario['foto']; 

                if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
                    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif'];
                    $orig = $_FILES['foto']['name'];
                    $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

                    if (in_array($ext, $extensoesPermitidas)) {
                        $fotoBlob = file_get_contents($_FILES['foto']['tmp_name']);
                        if ($fotoBlob === false) {
                            $erro = 'Erro ao ler o arquivo da foto.';
                        }
                    } else {
                        $erro = 'Formato de foto não permitido.';
                    }
                }

                if ($erro === '') {
                    $dadosUpdate = [
                        'nome'   => $novoNome,
                        'username' => $novoUser,
                        'foto'    => $fotoBlob,
                        'senha'   => '' 
                    ];

                    if ($novaSenha !== '') {
                        $dadosUpdate['senha'] = $novaSenha;
                    }

                    $this->userModel->updateProfile($_SESSION['usuario_id'], $dadosUpdate);
                    $sucesso = 'Perfil atualizado com sucesso.';
                    $usuario = $this->userModel->findById($_SESSION['usuario_id']);
                }

            }
        }

        require __DIR__ . '/../../views/profile/profile.view.php';
    }
}
