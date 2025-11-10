<?php
// Configurações do Banco de Dados
define('DB_HOST', '127.0.0.1'); // ou 'localhost'
define('DB_NAME', 'portaldocorretor'); // O banco que você criou
define('DB_USER', 'root'); // O usuário (pode ser 'root' por enquanto)
define('DB_PASS', 'Edu@244$'); // A senha que você definiu
define('DB_CHARSET', 'utf8mb4');

// Configuração do DSN (Data Source Name) para o PDO
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // Em produção, você não deve exibir o erro, apenas logar.
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Agora, a variável $pdo está disponível para quem incluir este arquivo.

?>