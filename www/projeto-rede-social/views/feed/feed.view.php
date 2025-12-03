<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <title>Feed - Minha Rede Social</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>
<nav class="barra-navegacao">
  <ul>
    <li><a href="feed.php">🏠 Início</a></li>
    <li><a href="pesquisa.php">🔍 Pesquisa</a></li>
    <li><a href="#nova">➕ Nova Postagem</a></li>
    <li><a href="perfil.php">👤 Perfil</a></li>
    <li><a href="logout.php" style="color:#74d69d;">Sair</a></li>
  </ul>
</nav>

<main class="conteudo-principal">
  <header class="cabecalho-pagina">
    <div class="info-perfil">
      <?php
      // helper para foto BLOB do usuário logado
      function fotoParaSrcFeed($fotoBlob) {
          if (empty($fotoBlob)) {
              return 'img/avatar-padrao.png';
          }
          $base64 = base64_encode($fotoBlob);
          return 'data:image/jpeg;base64,' . $base64;
      }
      ?>
      <img src="<?= fotoParaSrcFeed($usuario['foto'] ?? null) ?>" alt="Foto de Perfil" class="avatar" />
      <div class="info-texto-perfil">
        <span class="nome-usuario"><?= htmlspecialchars($usuario['nome']) ?></span>
        <span class="nickname-usuario">@<?= htmlspecialchars($usuario['username']) ?></span>
      </div>
      <a href="perfil.php" class="btn btn-editar-perfil">Editar Perfil</a>
    </div>

    <?php if (!empty($erro)): ?>
      <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form id="nova" class="form-nova-postagem" method="post" action="feed.php">
      <textarea name="mensagem" placeholder="No que está pensando?" required></textarea>
      <div class="form-actions">
        <button type="submit" class="btn btn-postar">Postar</button>
      </div>
    </form>
  </header>

  <?php
  // helper para foto BLOB dos autores dos posts
  function fotoParaSrcAutor($fotoBlob) {
      if (empty($fotoBlob)) {
          return 'img/avatar-padrao.png';
      }
      $base64 = base64_encode($fotoBlob);
      return 'data:image/jpeg;base64,' . $base64;
  }
  ?>

  <section class="feed">
    <?php if (empty($posts)): ?>
      <p>Seu feed ainda está vazio. Comece fazendo uma postagem!</p>
    <?php else: ?>
      <?php foreach ($posts as $post): ?>
        <?php $srcAutor = fotoParaSrcAutor($post['foto'] ?? null); ?>
        <article class="post">
          <div class="post-header">
            <img src="<?= $srcAutor ?>" alt="Foto de Perfil" class="avatar-post" />
            <div class="post-info-autor">
              <span class="nome-autor"><?= htmlspecialchars($post['nome']) ?></span>
              <span class="nickname-autor">@<?= htmlspecialchars($post['username']) ?></span>
              <span style="font-size:12px;color:#abb2f9;"><?= htmlspecialchars($post['data_criacao']) ?></span>
            </div>
          </div>

          <div class="post-content">
            <p><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
          </div>

          <div class="post-footer">
            <div class="post-actions">
              <!-- form de curtida controlado por JS (AJAX) -->
              <form class="form-like" data-post-id="<?= (int)$post['id'] ?>">
                <button type="button" class="like-btn" title="Curtir / Remover curtida">
                  <?= !empty($post['ja_curtiu']) ? '💔' : '❤' ?>
                </button>
                <span class="like-count"><?= (int)$post['curtidas'] ?></span> curtidas
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>

<!-- ========= AJAX para curtir/descurtir sem recarregar ========= -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.form-like').forEach(function (form) {
    form.addEventListener('click', function (e) {
      if (!e.target.classList.contains('like-btn')) return;

      const postId = form.getAttribute('data-post-id');
      const btn    = form.querySelector('.like-btn');
      const span   = form.querySelector('.like-count');

      fetch('feed.php', {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'acao=curtir&post_id=' + encodeURIComponent(postId)
      })
      .then(r => r.json())
      .then(data => {
        if (!data || !data.sucesso) return;
        btn.textContent = data.ja_curtiu ? '💔' : '❤';
        span.textContent = data.curtidas;
      })
      .catch(console.error);
    });
  });
});
</script>
</body>
</html>
