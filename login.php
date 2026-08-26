<?php
require __DIR__.'/includes/init.php';
if (current_user()) redirect('index.php');
$error='';
if (is_post()) {
    verify_csrf();
    $email=trim(post_value('email', '')); $senha=post_value('senha', '');
    $stmt=$pdo->prepare('SELECT id,nome,email,senha,tipo,foto,data_criacao FROM usuarios WHERE email=:email LIMIT 1');
    $stmt->execute(['email'=>$email]); $u=$stmt->fetch();
    if ($u && password_verify($senha,$u['senha'])) {
        unset($u['senha']); $_SESSION['user']=$u; session_regenerate_id(true); redirect('index.php');
    }
    $error='E-mail ou senha incorretos.';
}
$pageTitle='Entrar'; include __DIR__.'/includes/header.php'; ?>
<main class="auth-page"><section class="auth-card"><div class="auth-visual"><span class="eyebrow">ACERVO MUSICAL</span><h1>Entre no seu lado A.</h1><p>Explore artistas, álbuns e músicas em um acervo com personalidade.</p><div class="record-art"></div></div><div class="auth-form"><h2>Entrar</h2><p>Use sua conta para acessar o acervo.</p><?php if($error): ?><div class="alert erro"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><label>E-mail<input type="email" name="email" required autocomplete="email"></label><label>Senha<input type="password" name="senha" required autocomplete="current-password"></label><button class="btn primary">Entrar</button></form><p class="muted">Ainda não tem conta? <a href="<?= e(base_url('cadastro.php')) ?>">Cadastre-se</a></p></div></section></main>
<?php include __DIR__.'/includes/footer.php'; ?>
