<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Cadastro - Minha Rede Social</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div class="centralizador">
  <div class="container-cadastro">
    <h1>Cadastro</h1>
    <?php if (!empty($erroMsg)): ?>
      <div class="erro"><?= htmlspecialchars($erroMsg) ?></div>
    <?php endif; ?>
    <form action="cadastro.php" method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="nome">Nome completo:</label>
        <input type="text" name="nome" id="nome" required value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="usuario">Nome de usuário:</label>
        <input type="text" name="usuario" id="usuario" required value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required minlength="6">
      </div>
      <div class="form-group">
        <label for="confirmar">Confirmar senha:</label>
        <input type="password" name="confirmar" id="confirmar" required minlength="6">
      </div>
      <div class="form-group">
        <label for="nascimento">Data de nascimento:</label>
        <input type="date" name="nascimento" id="nascimento" required value="<?= htmlspecialchars($_POST['nascimento'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="genero">Gênero:</label>
        <select name="genero" id="genero" required>
          <option value="">Selecione</option>
          <option value="Feminino" <?= (($_POST['genero'] ?? '') == 'Feminino') ? 'selected' : '' ?>>Feminino</option>
          <option value="Masculino" <?= (($_POST['genero'] ?? '') == 'Masculino') ? 'selected' : '' ?>>Masculino</option>
          <option value="Outro" <?= (($_POST['genero'] ?? '') == 'Outro') ? 'selected' : '' ?>>Outro</option>
        </select>
      </div>
      <div class="form-group">
        <label for="foto">Foto de perfil (opcional):</label>
        <input type="file" name="foto" id="foto" accept="image/*">
      </div>
      <button type="submit" class="botao-cadastro">Cadastrar</button>
    </form>
    <div class="link-login">
      <span>Já tem conta?</span>
      <a href="index.php">Faça login</a>
    </div>
  </div>
</div>
</body>
</html>
