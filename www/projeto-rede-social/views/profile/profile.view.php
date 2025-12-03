<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Perfil do Usuário</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<nav class="barra-navegacao">
  <ul>
    <li><a href="feed.php">🏠 Início</a></li>
    <li><a href="pesquisa.php">🔍 Pesquisa</a></li>
    <li><a href="feed.php#nova">➕ Nova Postagem</a></li>
    <li><a href="perfil.php">👤 Perfil</a></li>
    <li><a href="logout.php" style="color:#74d69d;">Sair</a></li>
  </ul>
</nav>

<div class="conteudo-perfil-editar">
  <?php
    $nome     = $usuario['nome'] ?? '';
    $username = $usuario['username'] ?? '';
    $email    = $usuario['email'] ?? '';
    $foto     = $usuario['foto'] ?? null;
    $nasc     = $usuario['data_nascimento'] ?? '';
    $genero   = $usuario['genero'] ?? '';

    function fotoParaSrc($fotoBlob) {
        if (empty($fotoBlob)) {
            return 'img/avatar-padrao.png'; 
        }
        $base64 = base64_encode($fotoBlob);
        return 'data:image/jpeg;base64,' . $base64;
    }
  ?>

  <section class="info-usuario">
    <h2>Informações do Usuário</h2>
    <img src="<?= fotoParaSrc($foto) ?>" alt="Foto de Perfil" />
    <p><strong>Nome:</strong> <?= htmlspecialchars($nome) ?></p>
    <p><strong>Usuário:</strong> @<?= htmlspecialchars($username) ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Nascimento:</strong> <?= htmlspecialchars($nasc) ?></p>
    <p><strong>Gênero:</strong> <?= htmlspecialchars($genero) ?></p>
  </section>

  <section class="editar-perfil">
    <h2>Editar Perfil</h2>
    <?php if (!empty($erro)): ?>
      <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <?php if (!empty($sucesso)): ?>
      <div class="sucesso"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" action="perfil.php">
      <div class="form-group">
        <label>Nome:</label>
        <input type="text" name="nome" required value="<?= htmlspecialchars($nome) ?>" />
      </div>
      <div class="form-group">
        <label>Usuário:</label>
        <input type="text" name="usuario" required value="<?= htmlspecialchars($username) ?>" />
      </div>
      <div class="form-group">
        <label>Nova Senha (opcional):</label>
        <input type="password" name="senha" minlength="6" />
      </div>
      <div class="form-group">
        <label>Confirmar Nova Senha:</label>
        <input type="password" name="confirmar_senha" minlength="6" />
      </div>
      <div class="form-group">
        <label>Foto atual:</label><br>
        <img src="<?= fotoParaSrc($foto) ?>" alt="Foto de Perfil" style="width:100px;height:100px;border-radius:50%;" />
      </div>
      <div class="form-group">
        <label>Alterar foto:</label>
        <input type="file" name="foto" accept="image/*" />
      </div>
      <button type="submit" class="botao-cadastro">Salvar alterações</button>
    </form>
  </section>
</div>
</body>
</html>
