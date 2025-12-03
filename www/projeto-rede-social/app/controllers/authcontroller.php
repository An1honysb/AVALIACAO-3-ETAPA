<?php
session_start();
require_once __DIR__ . '/../models/user.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin(string $erro = '', string $sucesso = '') {
        $erroMsg    = $erro;
        $sucessoMsg = $sucesso;
        require __DIR__ . '/../../views/auth/login.view.php';
    }

    public function login() {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $erro  = '';

        if ($email === '' || $senha === '') {
            $erro = 'Preencha todos os campos.';
            return $this->showLogin($erro);
        }

        $usuario = $this->userModel->findByEmail($email);
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            header('Location: feed.php');
            exit;
        } else {
            $erro = 'E-mail ou senha inválidos.';
            return $this->showLogin($erro);
        }
    }

    public function showRegister(string $erro = '') {
        $erroMsg = $erro;
        require __DIR__ . '/../../views/auth/register.view.php';
    }

    public function register() {
        $dadosForm = [
            'nome'       => trim($_POST['nome'] ?? ''),
            'username'   => trim($_POST['usuario'] ?? ''),
            'email'      => trim($_POST['email'] ?? ''),
            'senha'      => $_POST['senha'] ?? '',
            'confirmar'  => $_POST['confirmar'] ?? '',
            'nascimento' => $_POST['nascimento'] ?? '',
            'genero'     => $_POST['genero'] ?? '',
        ];

        
        if (
            $dadosForm['nome'] === '' || $dadosForm['username'] === '' || $dadosForm['email'] === '' ||
            $dadosForm['senha'] === '' || $dadosForm['confirmar'] === '' ||
            $dadosForm['nascimento'] === '' || $dadosForm['genero'] === ''
        ) {
            return $this->showRegister('Preencha todos os campos.');
        }

        if (!filter_var($dadosForm['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->showRegister('E-mail inválido.');
        }

        if ($this->userModel->findByEmail($dadosForm['email'])) {
            return $this->showRegister('E-mail já cadastrado.');
        }

        if ($this->userModel->findByUsername($dadosForm['username'])) {
            return $this->showRegister('Nome de usuário já cadastrado.');
        }

        if (!preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $dadosForm['senha'])) {
            return $this->showRegister('A senha deve ter pelo menos 6 caracteres, 1 letra maiúscula e 1 número.');
        }

        if ($dadosForm['senha'] !== $dadosForm['confirmar']) {
            return $this->showRegister('As senhas não coincidem.');
        }

        if (strtotime($dadosForm['nascimento']) === false || strtotime($dadosForm['nascimento']) > time()) {
            return $this->showRegister('Data de nascimento inválida.');
        }

        $genero = strtolower($dadosForm['genero']);
        if (!in_array($genero, ['feminino','masculino','outro'], true)) {
            return $this->showRegister('Gênero inválido.');
        }

        $fotoBlob = null; 
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $extensoesPermitidas = ['jpg','jpeg','png','gif'];
            $orig = $_FILES['foto']['name'];
            $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            if (!in_array($ext, $extensoesPermitidas, true)) {
                return $this->showRegister('Formato de foto não permitido. Use JPG, PNG ou GIF.');
            }

            $fotoBlob = file_get_contents($_FILES['foto']['tmp_name']);
            if ($fotoBlob === false) {
                return $this->showRegister('Erro ao ler o arquivo da foto.');
            }
        }

        $dadosInsert = [
            'nome'            => $dadosForm['nome'],
            'username'        => $dadosForm['username'],
            'email'           => $dadosForm['email'],
            'senha'           => password_hash($dadosForm['senha'], PASSWORD_DEFAULT),
            'data_nascimento' => $dadosForm['nascimento'],
            'genero'          => $genero,
            'foto'            => $fotoBlob     
        ];

        if ($this->userModel->createUser($dadosInsert)) {
            header('Location: index.php?cadastro=ok');
            exit;
        } else {
            return $this->showRegister('Erro ao cadastrar. Tente novamente.');
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
