<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function findByEmail(string $email) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByUsername(string $username) {
        $stmt = $this->pdo->prepare("SELECT * FROM usuarios WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public function findById(int $id) {
        $stmt = $this->pdo->prepare("
            SELECT id, nome, username, email, data_nascimento, genero, foto, data_cadastro
            FROM usuarios
            WHERE id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function createUser(array $dados): bool {
        $sql = "INSERT INTO usuarios
                (nome, username, email, senha, foto, data_nascimento, genero)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['username'],
            $dados['email'],
            $dados['senha'],           
            $dados['foto'],            
            $dados['data_nascimento'],
            $dados['genero']
        ]);
    }

    public function updateProfile(int $id, array $dados): bool {
        $campos = ["nome = ?", "username = ?", "foto = ?"];
        $params = [$dados['nome'], $dados['username'], $dados['foto']];

        if (!empty($dados['senha'])) {
            $campos[] = "senha = ?";
            $params[] = password_hash($dados['senha'], PASSWORD_DEFAULT);
        }

        $params[] = $id;

        $sql = "UPDATE usuarios SET " . implode(", ", $campos) . " WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public function searchUsers(string $termo, int $meuId): array {
        $like = "%{$termo}%";
        $stmt = $this->pdo->prepare(
            "SELECT id, nome, username, foto
             FROM usuarios
             WHERE (nome LIKE ? OR username LIKE ?)
               AND id <> ?
             ORDER BY nome"
        );
        $stmt->execute([$like, $like, $meuId]);
        return $stmt->fetchAll();
    }
}
