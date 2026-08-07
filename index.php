<?php
require_once __DIR__ . '/helpers.php';
initSession();

$page = sanitizeGet('page', 'login');

// Redirecionar usuário autenticado sem page
if (empty($_GET['page']) && !empty($_SESSION['user'])) {
    $nivel = userNivel();
    if ($nivel === NIVEL_ADMIN)    redirect('dashboard');
    if ($nivel === NIVEL_FORMADOR) redirect('reserva');
    if ($nivel === NIVEL_ESTUDIO)  redirect('dashboard');
    redirect('login');
}

// Guard geral (exceto login, check-login e alterar-senha)
$publicPages = ['login', 'check-login', 'alterar-senha', 'processa-senha'];
if (!in_array($page, $publicPages) && empty($_SESSION['user'])) {
    redirect('login');
}

// Roteamento
$map = [
    'login'         => 'templates/login.php',
    'check-login'   => 'actions/check_login.php',
    'dashboard'     => 'templates/indicadores.php',
    'reserva'       => 'templates/reserva_form.php',
    'reservas'      => 'templates/reservas.php',
    'estudio'       => 'templates/estudios.php',
    'horas-estudio' => 'templates/horas_estudio.php',
    'admin'         => 'templates/admin_niveis.php',
    'usuario'       => 'templates/usuario.php',
    'alterar-senha' => 'templates/alterar_senha.php',
    'processa-senha'=> 'actions/processa_senha.php',
    'salvar-reserva'=> 'actions/salvar_reserva.php',
    'acao-reserva'  => 'actions/acao_reserva.php',
    'bloquear'      => 'templates/bloquear.php',
    'logout'        => 'actions/logout.php',
];

$file = $map[$page] ?? null;

if ($file && file_exists(__DIR__ . '/' . $file)) {
    require __DIR__ . '/' . $file;
} else {
    require __DIR__ . '/templates/login.php';
}
