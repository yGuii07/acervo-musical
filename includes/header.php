<?php
$pageTitle = isset($pageTitle) ? $pageTitle : 'Acervo Musical';
$active = isset($active) ? $active : '';
$user = current_user();
$flash = consume_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#151313">
<title><?= e($pageTitle) ?> | Acervo Musical</title>
<link rel="stylesheet" href="<?= e(base_url('assets/css/app.css')) ?>?v=5">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a class="brand" href="<?= e(base_url('index.php')) ?>"><img src="<?= e(base_url('assets/img/logo-acervo-musical-80s.png')) ?>" alt="Acervo Musical"></a>
    <?php if ($user): ?>
    <button class="nav-toggle" type="button" aria-label="Abrir menu" aria-controls="main-nav" aria-expanded="false">☰</button>
    <nav class="main-nav" id="main-nav">
      <a class="<?= $active==='home'?'active':'' ?>" href="<?= e(base_url('index.php')) ?>">Início</a>
      <a class="<?= $active==='musicas'?'active':'' ?>" href="<?= e(base_url('musicas/index.php')) ?>">Músicas</a>
      <a class="<?= $active==='albuns'?'active':'' ?>" href="<?= e(base_url('albuns/index.php')) ?>">Álbuns</a>
      <a class="<?= $active==='artistas'?'active':'' ?>" href="<?= e(base_url('artistas/index.php')) ?>">Artistas</a>
      <a class="<?= $active==='generos'?'active':'' ?>" href="<?= e(base_url('generos.php')) ?>">Gêneros</a>
      <a class="<?= $active==='favoritos'?'active':'' ?>" href="<?= e(base_url('favoritos.php')) ?>">Favoritos</a>
      <?php if (is_admin()): ?><a class="admin-link" href="<?= e(base_url('admin/index.php')) ?>">Painel</a><?php endif; ?>
    </nav>
    <div class="user-menu">
      <a class="user-name" href="<?= e(base_url('usuario/perfil.php')) ?>"><?= e($user['nome']) ?></a>
      <a class="logout" href="<?= e(base_url('logout.php')) ?>" title="Encerrar sessão">Sair</a>
    </div>
    <?php endif; ?>
  </div>
</header>
<?php if ($user): ?>
<div class="global-search-wrap"><form class="container global-search" action="<?= e(base_url('search.php')) ?>"><span aria-hidden="true">⌕</span><input aria-label="Pesquisar no acervo" name="q" value="<?= e(get_value('q', '')) ?>" placeholder="Pesquisar música, artista ou álbum..." autocomplete="off"><button>Pesquisar</button></form></div>
<?php endif; ?>
<?php if ($flash): ?><div class="container"><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div></div><?php endif; ?>
