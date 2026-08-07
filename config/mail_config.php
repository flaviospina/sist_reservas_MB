<?php
/**
 * Configurações de SMTP
 * Edite com as credenciais do servidor de e-mail do CECAPE
 */

// ── Credenciais SMTP ──────────────────────────────────────────
define('SMTP_HOST',     'mail.cecapescs.com.br');  // servidor SMTP
define('SMTP_PORT',     587);                       // 587 = TLS | 465 = SSL | 25 = sem criptografia
define('SMTP_SECURE',   'tls');                     // 'tls', 'ssl' ou '' (sem criptografia)
define('SMTP_USER',     'no-reply.cecape@scseduca.com.br');
define('SMTP_PASS',     'scseduca');          // ← Substitua pela senha do e-mail
define('SMTP_FROM',     'no-reply.cecape@scseduca.com.br');
define('SMTP_NAME',     'Sistema de Reservas MB — CECAPE');

// ── Destinatários fixos ───────────────────────────────────────
define('MAIL_CECAPE', 'suporte.cecape@scseduca.com.br');
define('MAIL_TI',     'ti.cecape@scseduca.com.br');