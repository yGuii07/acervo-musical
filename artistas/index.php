<?php
require dirname(__DIR__).'/includes/init.php';
require_login();

$q = trim(get_value('q', ''));
$sql = "SELECT a.*, g.nome genero,
        (SELECT COUNT(*) FROM albuns al WHERE al.artista_id=a.id) total_albuns,
        (SELECT COUNT(*) FROM musicas m WHERE m.artista_id=a.id) total_musicas
        FROM artistas a
        LEFT JOIN generos g ON g.id=a.genero_principal_id";
$params = [];

if ($q !== '') {
    $sql .= ' WHERE a.nome LIKE :q';
    $params['q'] = "%$q%";
}

$sql .= ' ORDER BY a.nome';
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$pageTitle = 'Artistas';
$active = 'artistas';
include dirname(__DIR__).'/includes/header.php';
?>
<main class="container catalog-page">
    <div class="page-title">
        <div>
            <span class="eyebrow dark">QUEM FAZ O SOM</span>
            <h1>Artistas</h1>
        </div>
        <?php if (is_admin()): ?>
            <a class="btn primary" href="<?= e(base_url('admin/artista_form.php')) ?>">+ Novo artista</a>
        <?php endif; ?>
    </div>

    <form class="filters compact">
        <input name="q" value="<?= e($q) ?>" placeholder="Pesquisar artista">
        <button class="btn primary">Pesquisar</button>
    </form>

    <div class="artist-grid">
        <?php foreach ($rows as $a): ?>
            <a class="artist-card" href="view.php?id=<?= $a['id'] ?>">
                <span class="artist-avatar" aria-hidden="true"><?= e(first_char($a['nome'])) ?></span>
                <div class="artist-content">
                    <h2><?= e($a['nome']) ?></h2>
                    <div class="artist-meta">
                        <span><?= e($a['pais'] ?: 'Origem não informada') ?></span>
                        <span><?= e($a['genero'] ?: 'Diversos') ?></span>
                    </div>
                    <small><?= (int)$a['total_albuns'] ?> álbuns • <?= (int)$a['total_musicas'] ?> músicas</small>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</main>
<?php include dirname(__DIR__).'/includes/footer.php'; ?>
