<?php
function require_login() {
    if (!current_user()) { flash('erro','Faça login para continuar.'); redirect('login.php'); }
}
function require_admin() {
    require_login();
    if (!is_admin()) { set_status_code(403); include dirname(__DIR__).'/403.php'; exit; }
}
