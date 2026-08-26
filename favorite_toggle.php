<?php
require __DIR__.'/includes/init.php'; require_login(); if(!is_post()) redirect('musicas/index.php'); verify_csrf(); $mid=(int)(post_value('musica_id', 0)); $uid=(int)current_user()['id'];
$st=$pdo->prepare('SELECT id FROM musicas WHERE id=:id');$st->execute(['id'=>$mid]);if(!$st->fetch()){flash('erro','Música não encontrada.');redirect('musicas/index.php');}
$st=$pdo->prepare('SELECT id FROM favoritos WHERE usuario_id=:u AND musica_id=:m');$st->execute(['u'=>$uid,'m'=>$mid]);$f=$st->fetch(); if($f){$pdo->prepare('DELETE FROM favoritos WHERE id=:id')->execute(['id'=>$f['id']]);}else{$pdo->prepare('INSERT INTO favoritos(usuario_id,musica_id) VALUES(:u,:m)')->execute(['u'=>$uid,'m'=>$mid]);}
$return=post_value('return', base_url('musicas/index.php')); if(strpos($return,'/') !== 0) $return=base_url('musicas/index.php'); header('Location: '.$return); exit;
