<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Login - Minha Rede Social</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<div class="centralizador">
  <div class="container-login">
    <h1>Login</h1>
    <?php if (!empty($sucessoMsg)): ?>
      <div class="erro" style="background:rgba(0,255,100,0.12);border-color:#74d69d;color:#c9ffdf;">
        <?= htmlspecialchars($sucessoMsg) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($erroMsg)): ?>
      <div class="erro"><?= htmlspecialchars($erroMsg) ?></div>
    <?php endif; ?>
    <form method="post" action="index.php">
      <div class="form-group">
        <label for="email">E-mail:</label>
        <input type="email" name="email" id="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="senha">Senha:</label>
        <input type="password" name="senha" id="senha" required minlength="6">
      </div>
      <button type="submit" class="botao-login">Entrar</button>
    </form>
    <div class="link-cadastro">
      <span>Não tem conta?</span>
      <a href="cadastro.php">Cadastre-se</a>
    </div>
  </div>
</div>
</body>
</html>
