<?php
require __DIR__.'/includes/init.php';
if (current_user()) redirect('index.php');
$error='';
if (is_post()) {
    verify_csrf(); $nome=trim(post_value('nome', '')); $email=trim(post_value('email', '')); $senha=post_value('senha', ''); $conf=post_value('confirmar', '');
    if (text_length($nome)<2 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($senha)<6 || $senha!==$conf) $error='Confira os dados. A senha deve ter ao menos 6 caracteres e as duas senhas precisam ser iguais.';
    else { $st=$pdo->prepare('SELECT id FROM usuarios WHERE email=:email'); $st->execute(['email'=>$email]); if($st->fetch()) $error='Já existe uma conta com este e-mail.'; else { $hash=password_hash($senha,PASSWORD_DEFAULT); $st=$pdo->prepare("INSERT INTO usuarios(nome,email,senha,tipo) VALUES(:nome,:email,:senha,'usuario')"); $st->execute(['nome'=>$nome,'email'=>$email,'senha'=>$hash]); flash('sucesso','Conta criada. Agora faça login.'); redirect('login.php'); } }
}
$pageTitle='Criar conta'; include __DIR__.'/includes/header.php'; ?>
<main class="auth-page"><section class="auth-card"><div class="auth-visual"><span class="eyebrow">NOVO OUVINTE</span><h1>Comece sua coleção.</h1><p>Uma conta simples para favoritar e organizar o que você gosta.</p><div class="record-art"></div></div><div class="auth-form"><h2>Criar conta</h2><?php if($error): ?><div class="alert erro"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><label>Nome<input name="nome" required maxlength="100"></label><label>E-mail<input type="email" name="email" required></label><label>Senha<input type="password" name="senha" required minlength="6"></label><label>Confirmar senha<input type="password" name="confirmar" required minlength="6"></label><button class="btn primary">Cadastrar</button></form><p class="muted">Já tem conta? <a href="<?= e(base_url('login.php')) ?>">Entrar</a></p></div></section></main>
<?php include __DIR__.'/includes/footer.php'; ?>
