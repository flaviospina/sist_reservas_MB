<?php
/**
 * Conexão PDO — única fonte de verdade.
 * NÃO repita credenciais em outros arquivos.
 *
 * As credenciais reais ficam em config/database.local.php — arquivo que
 * existe SOMENTE no servidor e está no .gitignore (nunca vai para o GitHub).
 * Use config/database.local.example.php como modelo para criá-lo.
 */
$localConfig = __DIR__ . '/database.local.php';
if (file_exists($localConfig)) {
    require $localConfig; // define DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_CHARSET
}

// Fallback para desenvolvimento local — NUNCA coloque credenciais reais aqui
if (!defined('DB_HOST'))    define('DB_HOST',    'localhost');
if (!defined('DB_NAME'))    define('DB_NAME',    '');
if (!defined('DB_USER'))    define('DB_USER',    '');
if (!defined('DB_PASS'))    define('DB_PASS',    '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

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
