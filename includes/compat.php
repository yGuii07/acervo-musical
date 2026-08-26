<?php
// Funções auxiliares para manter compatibilidade com versões antigas do PHP.
if (!function_exists('hash_equals')) {
    function hash_equals($known, $user) {
        if (!is_string($known) || !is_string($user) || strlen($known) !== strlen($user)) return false;
        $result = 0;
        for ($i = 0, $len = strlen($known); $i < $len; $i++) $result |= ord($known[$i]) ^ ord($user[$i]);
        return $result === 0;
    }
}

if (!defined('PASSWORD_BCRYPT')) define('PASSWORD_BCRYPT', 1);
if (!defined('PASSWORD_DEFAULT')) define('PASSWORD_DEFAULT', PASSWORD_BCRYPT);

if (!function_exists('password_hash')) {
    function password_hash($password, $algo, $options = array()) {
        $cost = isset($options['cost']) ? (int)$options['cost'] : 10;
        if ($cost < 4 || $cost > 31) $cost = 10;
        $raw = function_exists('openssl_random_pseudo_bytes') ? openssl_random_pseudo_bytes(16) : sha1(uniqid(mt_rand(), true), true);
        $salt = substr(str_replace('+', '.', base64_encode($raw)), 0, 22);
        $hash = crypt($password, sprintf('$2y$%02d$%s', $cost, $salt));
        return (is_string($hash) && strlen($hash) > 20) ? $hash : false;
    }
}

if (!function_exists('password_verify')) {
    function password_verify($password, $hash) {
        $check = crypt($password, $hash);
        return is_string($check) && strlen($check) === strlen($hash) && hash_equals($hash, $check);
    }
}
