# Sistema de Reservas — Estúdio MB (CECAPE)

Sistema web para agendamento e gestão de reservas dos estúdios de gravação da
empresa MB, utilizado pelo **CECAPE — Centro de Capacitação dos Profissionais da
Educação** (Secretaria Municipal de Educação de São Caetano do Sul).

Permite que professores/formadores solicitem horários de gravação, que a
empresa MB analise as solicitações (aceitar, recusar ou propor outro horário) e
registre a conclusão das gravações, com notificações automáticas por e-mail em
todas as etapas.

- **URL de produção:** `https://cecapescs.com.br/sist_reserv/reservas-estudio/`
- **Stack:** PHP 8+ (sem framework), MySQL/MariaDB (PDO), HTML/CSS/JS puro, SweetAlert2

---

## Níveis de acesso

| Nível | Constante | Página inicial | O que pode fazer |
|---|---|---|---|
| 1 — Administrador | `NIVEL_ADMIN` | Dashboard | Tudo: gerencia usuários e níveis, aceita/recusa/propõe horário, marca gravação, exclui reservas |
| 2 — Formador (Professor) | `NIVEL_FORMADOR` | Nova Reserva | Solicita reservas e acompanha apenas as suas |
| 3 — Estúdio (Empresa MB) | `NIVEL_ESTUDIO` | Dashboard | Analisa reservas: aceita, recusa (com motivo), propõe outro horário e marca gravação concluída |

### Fluxo de primeiro acesso

Usuários novos (ou com senha resetada pelo admin com a opção "Exigir troca")
nascem com `pri_acesso = 0`. No primeiro login são redirecionados para a página
de definição de senha e, após salvá-la, seguem direto para a página inicial do
seu nível.

---

## Fluxo da reserva

1. **Solicitação** — o professor preenche o formulário (ambiente, sala/escola,
   data, hora, curso, briefing, material). Estado inicial: `Pendente`. Em caso
   de erro de validação, os dados digitados são preservados no formulário.
2. **Análise pela empresa MB** (tela *Reservas*):
   - ✅ **Aceitar** → estado `Aceita`;
   - ❌ **Recusar** (motivo obrigatório) → estado `Recusada`;
   - 🕒 **Propor outro horário** → estado `Horario Proposto`. O professor
     recebe e-mail com dois botões:
     - **Aceitar o horário proposto** → a reserva é confirmada automaticamente
       no novo horário (link público com token, sem exigir login);
     - **Solicitar novo agendamento** → a solicitação atual é encerrada e o
       professor é direcionado a um novo formulário já pré-preenchido com os
       dados da solicitação anterior (`?ref=ID`).
3. **Gravação** — após a data, a empresa MB marca na tabela (botão 🎥) se a
   gravação foi **Concluída** ou **Não concluída** (coluna *Gravação*).

### E-mails automáticos

| Evento | Professor | Empresa MB (`estudiombmidia@gmail.com`) | TI (`ti.cecape@scseduca.com.br`) |
|---|---|---|---|
| Nova solicitação | ✔ confirmação personalizada ("Prof. Fulano, recebemos sua solicitação…") | ✔ "O Prof. Fulano fez a solicitação abaixo" + botão para o sistema | ✔ aviso de criação |
| Reserva aceita | ✔ aprovação com endereço do estúdio | — | ✔ aviso |
| Reserva recusada | ✔ com o motivo | — | ✔ aviso |
| Proposta de horário | ✔ com botões *Aceitar* / *Novo agendamento* | — | ✔ aviso |
| Professor responde à proposta | ✔ (confirmação, se aceitou) | — | ✔ aviso |
| Voltou para pendente | — | — | ✔ aviso |
| Gravação concluída/não | — | — | ✔ aviso |
| Reserva excluída | — | — | ✔ aviso |

**Resumo da regra:** a TI recebe aviso de **toda** ação executada no sistema; a
empresa MB recebe **todas as solicitações** de reserva; o professor recebe
e-mails personalizados (identificado pelo nome) nas etapas que lhe dizem
respeito. Os endereços são definidos em `actions/mail_helper.php`
(`MAIL_MB`, `MAIL_TI`, `MAIL_FROM`) — os templates ficam no mesmo arquivo e
compartilham a mesma folha de estilos (`emailBase`).

---

## Estrutura do projeto

```
├── index.php                  # Front controller (roteamento por ?page=)
├── helpers.php                # Sessão, CSRF, auth, redirect, flash, homePage()
├── config/
│   ├── config.php             # BASE_URL, SITE_URL, níveis, timezone, DEBUG_MODE
│   ├── database.php           # Conexão PDO (getConnection)
│   └── mail_config.php        # Credenciais SMTP (diagnóstico)
├── actions/
│   ├── check_login.php        # Autenticação (bcrypt + migração de MD5 legado)
│   ├── logout.php
│   ├── processa_senha.php     # Troca de senha (inclui 1º acesso)
│   ├── salvar_perfil.php      # Nome/e-mail do próprio usuário
│   ├── salvar_reserva.php     # Cria reserva + e-mails (prof/MB/TI)
│   ├── acao_reserva.php       # Aceitar/recusar/pendente/propor/gravação/excluir
│   ├── responder_proposta.php # Botões do e-mail de proposta (link público c/ token)
│   ├── admin_usuario.php      # CRUD de usuários (c/ "exigir troca de senha")
│   ├── admin_nivel.php        # CRUD de níveis de acesso
│   ├── mail_helper.php        # Envio + templates de e-mail
│   └── smtp_mailer.php        # Envio SMTP alternativo (diagnóstico)
├── templates/
│   ├── login.php              # Tela de login
│   ├── alterar_senha.php      # Troca de senha / 1º acesso
│   ├── indicadores.php        # Dashboard (admin e estúdio)
│   ├── reserva_form.php       # Formulário de nova reserva (repopula dados)
│   ├── reservas.php           # Tabela de reservas (estados, gravação, ações)
│   ├── estudios.php           # Galeria dos estúdios
│   ├── usuario.php            # Perfil do usuário
│   ├── admin_niveis.php       # Administração de níveis e usuários
│   ├── header.php / footer.php
│   └── partials/              # head, modal LGPD
├── assets/                    # CSS, JS, imagens dos estúdios
├── database_fix_reservas.sql              # Criação/ajuste da tabela reservas
├── database_update_gravacao_proposta.sql  # Gravação concluída + proposta de horário
├── diagnostico.php            # Diagnóstico de banco/tabelas
└── diagnostico_email.php      # Diagnóstico de envio de e-mail
```

### Rotas (`index.php?page=...`)

| Página | Arquivo | Acesso |
|---|---|---|
| `login`, `check-login` | login/autenticação | público |
| `alterar-senha`, `processa-senha` | troca de senha | público (1º acesso) / logado |
| `responder-proposta` | resposta à proposta de horário | público (token) |
| `dashboard` | indicadores | admin, estúdio |
| `reserva` | novo formulário (aceita `?ref=ID` p/ pré-preencher) | admin, formador |
| `reservas` | tabela de reservas | logado |
| `estudio` | galeria de estúdios | logado |
| `usuario` | perfil | logado |
| `admin` | níveis e usuários | admin |
| `salvar-reserva`, `acao-reserva` | ações (POST + CSRF) | logado |
| `logout` | sair | logado |

---

## Banco de dados

Principais tabelas (MySQL/MariaDB, `utf8mb4`):

- **`usuarios`** — `id, nome, username, email, password (bcrypt), nivel_acesso_id, pri_acesso`
- **`niveis_acesso`** — `id, descricao`
- **`reservas`** — `id, usuario_id, sala, data, hora, curso, ambiente, escola_id,
  data_operacao, material, briefing_modulos, briefing_atividades,
  briefing_publico, briefing_outros, estado, motivo, gravacao_concluida,
  hora_proposta, token_proposta, created_at`
  - `estado`: `Pendente | Aceita | Recusada | Horario Proposto`
  - `gravacao_concluida`: `NULL` (não informado) / `1` (concluída) / `0` (não concluída)
  - `hora_proposta` + `token_proposta`: usados na proposta de novo horário
- **`cursos`**, **`tipos_ensino`**, **`escolas`** — tabelas de apoio do formulário (opcionais; o sistema não quebra se não existirem)

### Migrações

Execute no phpMyAdmin, nesta ordem, conforme a necessidade:

1. `database_fix_reservas.sql` — cria/completa a tabela `reservas`;
2. `database_update_gravacao_proposta.sql` — adiciona `gravacao_concluida`,
   `hora_proposta`, `token_proposta` e o estado `Horario Proposto`.

> O `acao_reserva.php` também cria essas colunas automaticamente na primeira
> ação executada, mas rodar o SQL manualmente é o caminho recomendado.

---

## Instalação / Deploy

1. Envie os arquivos para o servidor (ex.: HostGator) na pasta
   `sist_reserv/reservas-estudio/`.
2. Ajuste `config/config.php`:
   - `BASE_URL` — caminho da aplicação no servidor;
   - `SITE_URL` — URL absoluta (usada nos links/botões dos e-mails);
   - `DEBUG_MODE` — `false` em produção.
3. Configure a conexão em `config/database.php`.
4. Execute as migrações SQL (seção acima).
5. Confira os e-mails em `actions/mail_helper.php` (`MAIL_MB`, `MAIL_TI`,
   `MAIL_FROM`) e, se usar o diagnóstico SMTP, `config/mail_config.php`.
6. Crie o primeiro usuário admin diretamente na tabela `usuarios`
   (`nivel_acesso_id = 1`); com `pri_acesso = 0` ele definirá a senha no
   primeiro login.

### Diagnóstico

- `diagnostico.php` — verifica conexão, tabelas e colunas (apague após o uso);
- `diagnostico_email.php` — testa o envio de e-mail (`?para=email@destino`).

---

## Segurança

- Senhas com **bcrypt** (`password_hash`); hashes MD5 legados são migrados
  automaticamente no login;
- **CSRF token** em todos os POSTs; sessão com cookie `HttpOnly` + `SameSite=Strict`;
- `session_regenerate_id` no login e na troca de senha;
- Consultas com **prepared statements** (PDO);
- Links de proposta de horário usam **token aleatório de 64 caracteres**
  (`random_bytes`), invalidado após o uso;
- Modal de consentimento **LGPD** no primeiro acesso do navegador.
