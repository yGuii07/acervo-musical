<?php
require __DIR__.'/includes/init.php';
require_login();

$q = trim(get_value('q', ''));
$musicas = array();
$artistas = array();
$albuns = array();

if ($q !== '') {
    $like = '%' . $q . '%';

    // Usa nomes de parâmetros diferentes em cada ocorrência para manter
    // compatibilidade com versões antigas do PDO/MySQL.
    $st = $pdo->prepare(
        'SELECT m.id, m.titulo, a.nome AS artista
         FROM musicas m
         JOIN artistas a ON a.id = m.artista_id
         WHERE m.titulo LIKE :q_musica OR a.nome LIKE :q_musica_artista
         ORDER BY m.titulo
         LIMIT 20'
    );
    $st->execute(array(
        'q_musica' => $like,
        'q_musica_artista' => $like
    ));
    $musicas = $st->fetchAll();

    $st = $pdo->prepare(
        'SELECT id, nome, pais
         FROM artistas
         WHERE nome LIKE :q_artista
         ORDER BY nome
         LIMIT 20'
    );
    $st->execute(array('q_artista' => $like));
    $artistas = $st->fetchAll();

    $st = $pdo->prepare(
        'SELECT al.id, al.titulo, a.nome AS artista
         FROM albuns al
         JOIN artistas a ON a.id = al.artista_id
         WHERE al.titulo LIKE :q_album OR a.nome LIKE :q_album_artista
         ORDER BY al.titulo
         LIMIT 20'
    );
    $st->execute(array(
        'q_album' => $like,
        'q_album_artista' => $like
    ));
    $albuns = $st->fetchAll();
}

$pageTitle = 'Pesquisa';
include __DIR__.'/includes/header.php';
?>
<main class="container search-page">
    <div class="page-title">
        <div>
            <span class="eyebrow dark">PESQUISA GLOBAL</span>
            <h1><?= $q !== '' ? 'Resultados para “'.e($q).'”' : 'Pesquise o acervo' ?></h1>
        </div>
    </div>

    <?php if ($q === ''): ?>
        <div class="empty">Digite algo na barra de pesquisa acima.</div>
    <?php else: ?>
        <div class="search-cols">
            <section>
                <h2>Músicas <span><?= count($musicas) ?></span></h2>
                <?php if (!$musicas): ?><p class="muted">Nenhuma música encontrada.</p><?php endif; ?>
                <?php foreach ($musicas as $r): ?>
                    <a href="<?= e(base_url('musicas/view.php?id='.$r['id'])) ?>">
                        <strong><?= e($r['titulo']) ?></strong>
                        <small><?= e($r['artista']) ?></small>
                    </a>
                <?php endforeach; ?>
            </section>

            <section>
                <h2>Álbuns <span><?= count($albuns) ?></span></h2>
                <?php if (!$albuns): ?><p class="muted">Nenhum álbum encontrado.</p><?php endif; ?>
                <?php foreach ($albuns as $r): ?>
                    <a href="<?= e(base_url('albuns/view.php?id='.$r['id'])) ?>">
                        <strong><?= e($r['titulo']) ?></strong>
                        <small><?= e($r['artista']) ?></small>
                    </a>
                <?php endforeach; ?>
            </section>

            <section>
                <h2>Artistas <span><?= count($artistas) ?></span></h2>
                <?php if (!$artistas): ?><p class="muted">Nenhum artista encontrado.</p><?php endif; ?>
                <?php foreach ($artistas as $r): ?>
                    <a href="<?= e(base_url('artistas/view.php?id='.$r['id'])) ?>">
                        <strong><?= e($r['nome']) ?></strong>
                        <small><?= e($r['pais']) ?></small>
                    </a>
                <?php endforeach; ?>
            </section>
        </div>
    <?php endif; ?>
</main>
<?php include __DIR__.'/includes/footer.php'; ?>
