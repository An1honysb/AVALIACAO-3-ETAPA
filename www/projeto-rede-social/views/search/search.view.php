<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Pesquisar Usuários</title>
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

<main class="conteudo-principal">
  <header class="cabecalho-pagina">
    <h2>Pesquisar Usuários</h2>
    <form method="get" action="pesquisa.php" style="margin-top:15px;">
      <div class="form-group">
        <label for="q">Nome ou username:</label>
        <input type="text" name="q" id="q" value="<?= htmlspecialchars($termo ?? '') ?>" />
      </div>
      <button type="submit" class="btn">Pesquisar</button>
    </form>
  </header>

  <?php if (!empty($mensagem)): ?>
    <p><?= htmlspecialchars($mensagem) ?></p>
  <?php endif; ?>

  <?php
  function fotoParaSrcPesquisa($fotoBlob) {
      if (empty($fotoBlob)) {
          return 'img/avatar-padrao.png'; 
      }
      $base64 = base64_encode($fotoBlob);
      return 'data:image/jpeg;base64,' . $base64;
  }
  ?>

  <?php if (!empty($resultados)): ?>
    <section class="feed">
      <?php foreach ($resultados as $user): ?>
        <?php
          $srcFoto = fotoParaSrcPesquisa($user['foto'] ?? null);
          $jaSigo  = $this->followModel->isFollowing($_SESSION['usuario_id'], $user['id']);
        ?>
        <article class="post">
          <div class="post-header">
            <img src="<?= $srcFoto ?>" alt="Foto de Perfil" class="avatar-post" />
            <div class="post-info-autor">
              <span class="nome-autor"><?= htmlspecialchars($user['nome']) ?></span>
              <span class="nickname-autor">@<?= htmlspecialchars($user['username']) ?></span>
            </div>
          </div>
          <div class="post-footer">
            <form method="post" action="pesquisa.php">
              <input type="hidden" name="seguido_id" value="<?= (int)$user['id'] ?>">
              <input type="hidden" name="voltar" value="pesquisa.php?q=<?= urlencode($termo ?? '') ?>">
              <button type="submit" class="btn">
                <?= $jaSigo ? 'Deixar de seguir' : 'Seguir' ?>
              </button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>
</main>
</body>
</html>
