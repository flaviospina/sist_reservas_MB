# Sistema de Reservas — Estúdio MB v2

## ⚠️ Antes de subir para o servidor

1. Edite `config/database.php` com suas credenciais
2. Edite `config/config.php` e defina `BASE_URL` (ex: `/sist_reserv/reservas-estudio`)
3. Certifique-se que `mod_rewrite` está ativo no Apache

## Melhorias de segurança v2

| Problema (v1) | Correção (v2) |
|---|---|
| **MD5** para senhas | `password_hash()` bcrypt + migração automática |
| Credenciais em múltiplos arquivos | Única fonte: `config/database.php` |
| Sem CSRF | Tokens CSRF em todos os formulários POST |
| `display_errors ON` em produção | Controlado por `DEBUG_MODE` |
| Caminhos absolutos hardcoded | Caminhos relativos via `BASE_URL` |
| Input sem sanitização | `sanitize()` / `sanitizePost()` helper |
| `criar_estrutura.php` exposto | Removido |
| `error_log` acessível | Bloqueado via `.htaccess` |

## Senhas padrão (MD5 legado → bcrypt automático no 1º login)
| Username | Nível |
|---|---|
| admin | Administrador |
| formador | Formadores |
| estudio | Estúdio MB |

## Estrutura
```
index.php              → Roteador central
helpers.php            → CSRF, sanitize, auth, flash
config/
  database.php         → Única conexão PDO
  config.php           → BASE_URL, níveis, debug
actions/               → Processamento POST/AJAX
templates/             → Views PHP
assets/css/style.css   → Tema escuro CECAPE
assets/js/app.js       → JS global
diagnostico.php        → APAGUE após uso!
```
