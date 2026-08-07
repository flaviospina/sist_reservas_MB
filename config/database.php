<?php
/**
 * Conexão PDO — única fonte de verdade.
 * NÃO repita credenciais em outros arquivos.
 */
define('DB_HOST',    'localhost');
define('DB_NAME',    'itthri79_cecape');
define('DB_USER',    'itthri79_cecape_user');
define('DB_PASS',    'Cecape2025@01');
define('DB_CHARSET', 'utf8mb4');

function getConnection(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Nunca expor detalhes em produção
            error_log('DB Connection error: ' . $e->getMessage());
            die(json_encode(['erro' => 'Erro interno. Contate o administrador.']));
        }
    }
    return $pdo;
}
