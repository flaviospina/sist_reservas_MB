<?php
require_once __DIR__ . '/../helpers.php';
initSession();
session_destroy();
header('Location: ' . BASE_URL . '/index.php?page=login');
exit;
