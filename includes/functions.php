<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

function text_length($value) {
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}
function first_char($value) {
    if (function_exists('mb_substr')) return mb_substr($value, 0, 1, 'UTF-8');
    return substr($value, 0, 1);
}
function set_status_code($code) {
    if (function_exists('http_response_code')) {
        http_response_code($code);
    } else {
        $map = array(403 => 'Forbidden', 404 => 'Not Found', 419 => 'Page Expired', 500 => 'Internal Server Error');
        $text = isset($map[$code]) ? $map[$code] : 'Error';
        header('HTTP/1.1 '.$code.' '.$text);
    }
}

function handle_uncaught_exception($exception) {
    // Registra detalhes técnicos no log do servidor e evita exibir stack trace ao usuário.
    error_log('Acervo Musical: '.get_class($exception).' - '.$exception->getMessage().' em '.$exception->getFile().':'.$exception->getLine());
    if (!headers_sent()) set_status_code(500);
    echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><title>Erro interno</title></head><body style="font-family:Arial,sans-serif;padding:40px;background:#111;color:#eee"><h1>Não foi possível concluir esta ação.</h1><p>Atualize a página e tente novamente. Se o problema continuar, verifique o log do servidor.</p></body></html>';
}

function get_value($key, $default = null) { return isset($_GET[$key]) ? $_GET[$key] : $default; }
function post_value($key, $default = null) { return isset($_POST[$key]) ? $_POST[$key] : $default; }
function server_value($key, $default = null) { return isset($_SERVER[$key]) ? $_SERVER[$key] : $default; }

function base_url($path = '') {
    $rootReal = realpath(dirname(__DIR__));
    $root = str_replace('\\', '/', $rootReal ? $rootReal : dirname(__DIR__));
    $docRaw = isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : '';
    $docReal = $docRaw !== '' ? realpath($docRaw) : false;
    $doc = str_replace('\\', '/', $docReal ? $docReal : $docRaw);
    $base = ($doc && strpos($root, $doc) === 0) ? substr($root, strlen($doc)) : '';
    $base = rtrim($base, '/');
    return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function redirect($path) { header('Location: ' . base_url($path)); exit; }
function is_post() { return server_value('REQUEST_METHOD', 'GET') === 'POST'; }
function flash($type, $message) { $_SESSION['flash'] = array('type'=>$type,'message'=>$message); }
function consume_flash() { $f = isset($_SESSION['flash']) ? $_SESSION['flash'] : null; unset($_SESSION['flash']); return $f; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        if (function_exists('openssl_random_pseudo_bytes')) $_SESSION['csrf'] = bin2hex(openssl_random_pseudo_bytes(32));
        else $_SESSION['csrf'] = sha1(uniqid(mt_rand(), true) . microtime(true));
    }
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">'; }
function verify_csrf() {
    $sessionToken = isset($_SESSION['csrf']) ? $_SESSION['csrf'] : '';
    $postToken = post_value('csrf', '');
    if (!$sessionToken || !hash_equals($sessionToken, $postToken)) {
        set_status_code(419);
        exit('Sessão expirada. Volte e tente novamente.');
    }
}
function current_user() { return isset($_SESSION['user']) ? $_SESSION['user'] : null; }
function is_admin() { $u=current_user(); return $u && isset($u['tipo']) && $u['tipo'] === 'administrador'; }
function cover_path($path, $id=1) {
    if ($path) return $path;
    $n=(($id-1)%8)+1;
    return base_url('assets/img/capas/capa-'.$n.'.svg');
}
function duration_to_seconds($duration) {
    if (!$duration) return 0;
    $parts = array_map('intval', explode(':', $duration));
    if (count($parts) === 3) return $parts[0] * 3600 + $parts[1] * 60 + $parts[2];
    if (count($parts) === 2) return $parts[0] * 60 + $parts[1];
    return 0;
}
function seconds_to_duration($s) { return floor($s/60).':'.str_pad((string)($s%60),2,'0',STR_PAD_LEFT); }
function display_duration($duration) { return $duration ? seconds_to_duration(duration_to_seconds($duration)) : '—'; }
function normalize_duration_input($duration) {
    $duration = trim((string)$duration);
    if ($duration === '') return null;
    if (!preg_match('/^(\d{1,3}):([0-5]\d)$/', $duration, $m)) return null;
    $seconds = ((int)$m[1]) * 60 + (int)$m[2];
    $h = (int)floor($seconds / 3600); $remaining = $seconds % 3600; $min = (int)floor($remaining / 60); $sec = $remaining % 60;
    return str_pad((string)$h,2,'0',STR_PAD_LEFT).':'.str_pad((string)$min,2,'0',STR_PAD_LEFT).':'.str_pad((string)$sec,2,'0',STR_PAD_LEFT);
}
