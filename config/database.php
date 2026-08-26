<?php
// Configuração de banco segura para repositório público.
// Valores locais podem ser definidos por variáveis de ambiente ou por
// config/database.local.php (arquivo ignorado pelo Git).

$config = array(
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'dbname' => getenv('DB_NAME') ?: 'acervo_musical',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
);

$localConfigFile = __DIR__ . '/database.local.php';
if (is_file($localConfigFile)) {
    $localConfig = require $localConfigFile;
    if (is_array($localConfig)) {
        $config = array_merge($config, $localConfig);
    }
}

try {
    $pdo = new PDO(
        'mysql:host=' . $config['host'] .
        ';port=' . $config['port'] .
        ';dbname=' . $config['dbname'] .
        ';charset=utf8',
        $config['username'],
        $config['password'],
        array(
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true,
        )
    );

    // Mantém compatibilidade com versões antigas do MySQL usadas no projeto.
    $pdo->exec('SET NAMES utf8');
} catch (PDOException $e) {
    if (function_exists('http_response_code')) {
        http_response_code(500);
    }

    exit('Não foi possível conectar ao banco. Revise a configuração local e confirme se o MySQL está em execução.');
}
