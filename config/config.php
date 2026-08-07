<?php
// Caminho base da aplicação no servidor
define('BASE_URL', '/sist_reserv/reservas-estudio');
define('APP_NAME', 'Sistema de Reservas - Estúdio MB');

// Níveis de acesso
define('NIVEL_ADMIN',    1);
define('NIVEL_FORMADOR', 2);
define('NIVEL_ESTUDIO',  3);

date_default_timezone_set('America/Sao_Paulo');

// Em produção mude para false
define('DEBUG_MODE', false);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
