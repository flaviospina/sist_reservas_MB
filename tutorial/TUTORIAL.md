# 📖 Tutorial Passo a Passo — Sistema de Reservas Estúdio MB

**CECAPE Dra. Zilda Arns — Secretaria de Educação de São Caetano do Sul (SP)**

Este tutorial apresenta, passo a passo e com imagens, todas as funcionalidades do **Sistema de Reservas do Estúdio MB**, a plataforma usada para agendar os estúdios de gravação da unidade Mídias e Bibliotecas (MB), as áreas internas (unidades escolares) e as áreas externas.

> 🔗 **Endereço de acesso:** `https://cecapescs.com.br/sist_reserv/reservas-estudio/index.php?page=login`

### 🆕 Novidades desta versão (agosto/2026)

- **Proposta de novo horário (🕒):** se o horário pedido não estiver disponível, a equipe do estúdio pode propor outro. O professor recebe um e-mail com dois botões — **aceitar o horário proposto** (a reserva é confirmada automaticamente) ou **solicitar novo agendamento** (abre um novo formulário já preenchido);
- **Coluna Gravação (🎥):** a equipe do estúdio registra em cada reserva se a gravação foi **Concluída** ou **Não concluída**;
- **E-mails automáticos reformulados:** o professor recebe mensagens personalizadas em cada etapa; a empresa MB recebe todas as novas solicitações; a TI é avisada de toda ação do sistema;
- **Primeiro acesso:** após definir a senha, o usuário entra direto na página inicial do seu perfil;
- **Reset de senha com troca obrigatória:** ao redefinir a senha de um usuário, o administrador pode exigir que ele troque a senha no próximo acesso;
- **Formulário preserva os dados:** se houver erro de validação ao solicitar reserva, os campos permanecem preenchidos.

---

## Sumário

1. [Acesso ao sistema (Login)](#1-acesso-ao-sistema-login)
2. [Conhecendo a interface — menu de navegação](#2-conhecendo-a-interface--menu-de-navegação)
3. [Painel de Indicadores](#3-painel-de-indicadores)
4. [Nova Reserva — solicitando um horário](#4-nova-reserva--solicitando-um-horário)
5. [Estúdio MB — conhecendo os espaços](#5-estúdio-mb--conhecendo-os-espaços)
6. [Reservas — consulta e gestão](#6-reservas--consulta-e-gestão)
7. [Admin — administração de usuários e níveis de acesso](#7-admin--administração-de-usuários-e-níveis-de-acesso)
8. [Config. — configurações do usuário](#8-config--configurações-do-usuário)
9. [Bloquear — bloqueio rápido de tela](#9-bloquear--bloqueio-rápido-de-tela)
10. [Sair do sistema](#10-sair-do-sistema)
11. [LGPD e Política de Privacidade](#11-lgpd-e-política-de-privacidade)
12. [Suporte](#12-suporte)

---

## 1. Acesso ao sistema (Login)

Ao abrir o endereço do sistema, você verá a tela de acesso:

![Tela de login — página completa](img/01-login-pagina-completa.png)

A tela é composta pelo cartão central de acesso, com os logos do CECAPE e da Prefeitura de São Caetano do Sul:

![Zoom no cartão de login](img/02-login-zoom-card.png)

### Passo a passo para entrar

**Passo 1.** No campo **USUÁRIO**, digite seu nome de usuário (ex.: `seu.usuario`).

**Passo 2.** No campo **SENHA**, digite sua senha. Se quiser conferir o que digitou, clique no ícone do **olho (👁)** à direita do campo — a senha ficará visível; clique novamente para ocultá-la.

![Formulário preenchido](img/04-login-zoom-preenchido.png)

![Senha visível após clicar no olho](img/05-login-zoom-senha-visivel.png)

**Passo 3.** Marque a caixa de aceite da **Política de Privacidade (LGPD)**. Este passo é **obrigatório** — o botão *Entrar* permanece desabilitado enquanto a caixa não for marcada.

![Checkbox de aceite da LGPD](img/06-login-zoom-checkbox-lgpd.png)

> 💡 **Dica:** antes de aceitar, você pode ler o documento clicando no link **"Política de Privacidade"**. Ele abre em uma janela sobreposta (veja a [seção 11](#11-lgpd-e-política-de-privacidade)).

**Passo 4.** Clique no botão **➡ Entrar**.

![Botão Entrar habilitado](img/07-login-zoom-botao-entrar.png)

Se as credenciais estiverem corretas, você será direcionado ao **Painel de Indicadores**.

---

## 2. Conhecendo a interface — menu de navegação

Após o login, uma **barra de navegação** fixa aparece no topo de todas as páginas:

![Menu de navegação superior](img/09-painel-zoom-menu-navegacao.png)

Da esquerda para a direita:

| Item | Função |
|---|---|
| **Logos / Estúdio MB** | Identificação do sistema |
| **Painel** | Painel de Indicadores (página inicial após o login) |
| **Nova Reserva** | Formulário para solicitar um novo agendamento |
| **Estúdio MB** | Vitrine dos espaços de gravação, com fotos e ficha técnica |
| **Reservas** | Listagem e gestão de todas as reservas |
| **Admin** | Administração de usuários e níveis de acesso (visível só para administradores) |
| **(Seu nome)** | Usuário conectado no momento |
| **Config.** | Configurações do seu perfil (nome, e-mail, senha) |
| **🔒 Bloquear** | Bloqueia a tela rapidamente, exigindo a senha para retornar |
| **↩ Sair** | Encerra a sessão |

---

## 3. Painel de Indicadores

O **Painel** é a página inicial do sistema e mostra uma visão geral das reservas:

![Painel de Indicadores — página completa](img/08-painel-pagina-completa.png)

### 3.1 Cartões de status das reservas

A primeira linha de cartões resume as reservas por situação:

![Indicadores de status](img/10-painel-zoom-indicadores-status.png)

- **📋 Total de Reservas** — todas as reservas já registradas;
- **📅 Reservas neste mês** — agendamentos do mês corrente;
- **⏳ Pendentes** — aguardando aprovação da equipe do Estúdio MB;
- **✅ Aceitas** — aprovadas e confirmadas;
- **❌ Recusadas** — não aprovadas.

### 3.2 Cartões por tipo de ambiente

A segunda linha mostra a distribuição por tipo de local:

![Indicadores por ambiente](img/11-painel-zoom-indicadores-ambientes.png)

- **🎬 Estúdios MB** — reservas nos estúdios de gravação;
- **🏢 Área Interna** — reservas em unidades escolares;
- **🌐 Área Externa** — reservas em locais externos.

### 3.3 Reservas por sala / local

Gráfico de barras com o volume de reservas de cada sala ou local:

![Reservas por sala/local](img/12-painel-zoom-reservas-por-sala.png)

### 3.4 Top usuários

Ranking dos usuários que mais realizam reservas:

![Top usuários](img/13-painel-zoom-top-usuarios.png)

No rodapé do painel há ainda o botão **"Ver todas as reservas"**, que leva diretamente à página **Reservas**.

---

## 4. Nova Reserva — solicitando um horário

Clique em **Nova Reserva** no menu superior. O formulário é dividido em quatro seções:

![Nova Reserva — página completa](img/14-nova-reserva-pagina-completa.png)

> ⚠️ Os campos marcados com **asterisco laranja (\*)** são obrigatórios.

### 4.1 Informações Básicas

![Seção Informações Básicas](img/15-nova-reserva-zoom-informacoes-basicas.png)

**Passo 1.** O campo **Formador** já vem preenchido com o seu nome (usuário conectado).

**Passo 2.** Em **Ambiente**, escolha uma das três opções:

- 🎬 **Estúdios da Empresa MB**
- 🏢 **Área Interna**
- 🌐 **Área Externa**

O formulário se adapta automaticamente à sua escolha:

**➤ Se escolher "Estúdios da Empresa MB"**, aparece o campo **Sala**, para selecionar o estúdio desejado (🎙 Estúdio 1 – PodCast, 🎓 Estúdio 2 – EAD ou 🟩 Estúdio 3 – Chroma Key):

![Ambiente Estúdios — campo Sala](img/16-nova-reserva-zoom-ambiente-estudio-sala.png)

**➤ Se escolher "Área Interna"** (ou "Área Externa"), aparece o campo **Unidade Escolar**, com a lista de escolas e equipamentos da rede (EMEFs, bibliotecas, centros educacionais etc.):

![Ambiente Área Interna — campo Unidade Escolar](img/17-nova-reserva-zoom-ambiente-area-interna-escola.png)

**Passo 3.** Informe a **Data** e a **Hora** desejadas para a gravação.

### 4.2 Curso

![Seção Curso](img/18-nova-reserva-zoom-secao-curso.png)

**Passo 4.** Preencha o **Nome do Curso** (obrigatório) e, se aplicável, a data de **Entrada na AutoriaSCS**.

### 4.3 Briefing — o que será feito durante a gravação

![Seção Briefing](img/19-nova-reserva-zoom-secao-briefing.png)

**Passo 5.** Informe:

- **Quantidade de Módulos** do curso/gravação;
- **Tipo / Público-Alvo** — EAD, Híbrido, Live / Transmissão ao vivo, Podcast / Audiovisual, Presencial ou Videoaula;
- **Descrição das Atividades** — descreva o que será gravado/realizado.

### 4.4 Material e Observações

![Seção Material e Observações](img/20-nova-reserva-zoom-secao-material.png)

**Passo 6.** Se necessário, descreva o **Material Extra Necessário** (equipamentos, recursos adicionais) e acrescente **Observações Adicionais**.

### 4.5 Enviando a solicitação

![Botões de ação](img/21-nova-reserva-zoom-botoes.png)

**Passo 7.** Clique em **📅 Solicitar Reserva**. A solicitação entra com o estado **⏳ Pendente**, até que a equipe responsável a aprove ou recuse. O botão **"Ver minhas reservas"** leva à listagem de reservas.

---

## 5. Estúdio MB — conhecendo os espaços

A página **Estúdio MB** é uma vitrine dos espaços de gravação, com descrição, ficha técnica e galeria de fotos de cada ambiente:

![Estúdio MB — página completa (Estúdio 01 – Podcast)](img/22-estudio-mb-pagina-completa-podcast.png)

### 5.1 Abas de navegação entre os espaços

Use as **abas** no topo para alternar entre os ambientes:

![Abas dos espaços](img/23-estudio-mb-zoom-abas.png)

### 5.2 Ficha técnica

Cada espaço tem um cartão com descrição e especificações (câmeras, microfones, iluminação, monitor, capacidade etc.) e o botão **"📅 Reservar este Estúdio"**, que abre o formulário de Nova Reserva:

![Ficha técnica do Estúdio 01](img/24-estudio-mb-zoom-ficha-tecnica.png)

### 5.3 Galeria de fotos

À direita fica a galeria de fotos do espaço selecionado:

![Galeria de fotos](img/25-estudio-mb-zoom-galeria.png)

Clique em qualquer foto para ampliá-la. No modo ampliado, use as **setas laterais (‹ ›)** para navegar entre as fotos e o **✕** para fechar:

![Foto ampliada (lightbox)](img/26-estudio-mb-lightbox-foto-ampliada.png)

### 5.4 Os cinco espaços disponíveis

**🎓 Estúdio 02 – EAD** — estúdio para gravação de videoaulas e cursos EAD:

![Estúdio 02 – EAD](img/27-estudio-mb-aba-estudio-02-ead.png)

**🟩 Estúdio 03 – Chroma Key** — estúdio com fundo verde para composição de cenários virtuais:

![Estúdio 03 – Chroma Key](img/28-estudio-mb-aba-estudio-03-chroma-key.png)

**☕ Café MB** — espaço de apoio e convivência:

![Café MB](img/29-estudio-mb-aba-cafe-mb.png)

**🎛 Switcher / Controle** — sala técnica de corte, mixagem e controle das gravações:

![Switcher / Controle](img/30-estudio-mb-aba-switcher-controle.png)

---

## 6. Reservas — consulta e gestão

A página **Reservas** lista todos os agendamentos registrados no sistema:

![Reservas — página completa](img/31-reservas-pagina-completa.png)

No topo, o contador de registros e o botão **"+ Nova Reserva"**, atalho para criar um novo agendamento:

![Cabeçalho com botão Nova Reserva](img/32-reservas-zoom-cabecalho-nova-reserva.png)

### 6.1 Filtros

É possível filtrar a lista por **Estado** (⏳ Pendente, ✅ Aceita, ❌ Recusada e 🕒 Horário Proposto) e por **Sala**. Escolha os valores e clique em **🔍 Filtrar**; o botão **Limpar** remove os filtros:

![Barra de filtros](img/33-reservas-zoom-filtros.png)

Exemplo de listagem após aplicar o filtro *Estado = Aceitas*:

![Filtro aplicado](img/37-reservas-filtro-aplicado.png)

### 6.2 Entendendo a tabela

![Linhas da tabela de reservas](img/34-reservas-zoom-tabela-linhas.png)

Cada linha traz: **ID** da reserva, **Professor** solicitante, **Data**, **Hora**, **Sala/Local** (etiqueta azul), **Curso**, **Estado** e **Gravação**:

- **⏳ (ampulheta)** — Pendente, aguardando análise;
- **✅ Aceita** — aprovada;
- **❌ Recusada** — não aprovada;
- **🕒 Horário Proposto** — a equipe do estúdio sugeriu outro horário e aguarda a resposta do professor. Nesse estado, a coluna **Hora** mostra o horário pedido e, logo abaixo, o horário proposto (ex.: `10:48 → 12:00`).

A coluna **Gravação** informa a situação da gravação daquela reserva:

- **—** — ainda não informado;
- **🎥 Concluída** (verde) — a gravação foi realizada;
- **🎥 Não concluída** (vermelho) — a gravação não foi realizada.

### 6.3 Ver detalhes de uma reserva

Clique no botão **[+]** no início da linha para expandir os detalhes completos — e-mail do solicitante, entrada na AutoriaSCS, ambiente, módulos, público, atividades, material extra e observações:

![Detalhes expandidos da reserva](img/35-reservas-zoom-detalhes-expandidos.png)

### 6.4 Ações (aprovação, recusa, proposta de horário, gravação e exclusão)

Na coluna **Ações**, os administradores dispõem de cinco botões:

![Linha com status e ações](img/36-reservas-zoom-linha-status-acoes.png)

- **✅ (verde)** — **Aceitar** a reserva: o professor recebe e-mail de aprovação com o endereço do estúdio;
- **❌ (vermelho)** — **Recusar** a reserva: o motivo é obrigatório e segue no e-mail enviado ao professor;
- **🕒 (relógio)** — **Propor outro horário** 🆕 (veja a [seção 6.5](#65-propor-outro-horário-));
- **🎥 (câmera)** — **Marcar a gravação** como concluída ou não 🆕 (veja a [seção 6.6](#66-gravação-concluída-));
- **🗑 (lixeira)** — **Excluir** o registro.

> ⚠️ **Atenção:** a exclusão remove definitivamente a reserva. Prefira **Recusar** quando quiser manter o histórico.

### 6.5 Propor outro horário 🆕

Quando o horário pedido pelo professor não está disponível — por exemplo, ele pediu **9h30**, mas o estúdio só tem **10h** — não é preciso recusar a solicitação:

**Passo 1.** Clique no botão **🕒** na linha da reserva. Uma janela mostra o horário solicitado e pede o **novo horário proposto**.

**Passo 2.** Informe o horário e clique em **Enviar proposta**:

![Janela Propor outro horário](img/50-reservas-modal-propor-horario.png)

O que acontece em seguida:

1. A reserva muda para o estado **🕒 Horário Proposto** e a coluna Hora passa a mostrar `horário pedido → horário proposto`:

![Linha com Horário Proposto](img/52-reservas-linha-horario-proposto.png)

2. O professor recebe um **e-mail com dois botões**:

![E-mail de proposta de novo horário](img/53-email-proposta-horario.png)
   - **✅ Aceitar o horário proposto** — a reserva é **confirmada automaticamente** no novo horário (o professor nem precisa entrar no sistema);
   - **📝 Solicitar novo agendamento** — a solicitação atual é encerrada e o professor é levado a um novo formulário já preenchido com os dados anteriores;
3. A equipe do estúdio e a TI são avisadas por e-mail da resposta do professor, e o novo estado aparece na tabela.

### 6.6 Gravação concluída 🆕

Após a data da gravação, registre o resultado:

**Passo 1.** Clique no botão **🎥** na linha da reserva.

**Passo 2.** Na janela *"A gravação foi concluída?"*, clique em **✔ Concluída** (verde) ou **✖ Não concluída** (vermelho):

![Janela A gravação foi concluída?](img/51-reservas-modal-gravacao.png)

O resultado aparece na coluna **Gravação** da tabela e a TI é notificada por e-mail.

### 6.7 E-mails automáticos 🆕

O sistema envia e-mails em todas as etapas — cada destinatário recebe um texto próprio:

| Evento | Professor | Empresa MB | TI CECAPE |
|---|---|---|---|
| Nova solicitação | ✔ confirmação | ✔ dados completos | ✔ aviso |
| Reserva aceita | ✔ | — | ✔ |
| Reserva recusada | ✔ com o motivo | — | ✔ |
| Proposta de horário | ✔ com botões | — | ✔ |
| Resposta do professor à proposta | ✔ | ✔ | ✔ |
| Gravação concluída / não concluída | — | — | ✔ |
| Reserva excluída | — | — | ✔ |

---

## 7. Admin — administração de usuários e níveis de acesso

> 🔐 Esta página é exclusiva de usuários com perfil **Administrador**.

![Administração — página completa](img/38-admin-pagina-completa.png)

### 7.1 Níveis de acesso

O primeiro bloco lista os níveis (perfis) existentes — **Administrador**, **Formadores** e **Estúdio MB**. É possível renomear um nível e clicar em **Salvar**, ou removê-lo com **Excluir**:

![Níveis de acesso](img/39-admin-zoom-niveis-de-acesso.png)

Para criar um novo nível, digite o nome no campo **"Novo nível de acesso..."** e clique em **+ Adicionar**:

![Adicionar novo nível](img/40-admin-zoom-novo-nivel.png)

### 7.2 Usuários

O segundo bloco lista todos os usuários cadastrados, com **ID, Nome, Username, E-mail, Nível** e **Status**:

![Cabeçalho do bloco de usuários](img/41-admin-zoom-usuarios-cabecalho.png)

![Tabela de usuários](img/42-admin-zoom-tabela-usuarios.png)

Sobre a coluna **Status**:

- **1º Acesso** — o usuário ainda não fez o primeiro login (ou terá de trocar a senha ao entrar);
- **Ativo** — usuário em uso normal.

### 7.3 Criar um novo usuário

**Passo 1.** Clique em **+ Novo Usuário**. Uma janela se abre:

![Modal Novo Usuário](img/43-admin-modal-novo-usuario.png)

**Passo 2.** Preencha **Nome**, **Username** (login), **E-mail**, escolha o **Nível** de acesso e defina uma **Senha** inicial.

**Passo 3.** Clique em **Salvar** (ou **Cancelar** para desistir).

### 7.4 Editar um usuário existente

Clique em **Editar** na linha do usuário. A mesma janela abre com os dados preenchidos — altere o que for necessário e clique em **Salvar**. No campo **Senha**, *deixe em branco para manter* a senha atual:

![Modal Editar Usuário](img/44-admin-modal-editar-usuario.png)

> 🆕 **Reset de senha com troca obrigatória:** ao digitar uma nova senha para um usuário existente, aparece a opção **"Exigir troca de senha no próximo acesso"** (marcada por padrão). Com ela marcada, o usuário será redirecionado para a página de alteração de senha no próximo login — ideal para resets: você informa uma senha provisória e ele define a definitiva. Desmarque se quiser que ele use a nova senha diretamente, sem troca obrigatória.

Para remover um usuário, use o botão **Excluir** na linha correspondente.

> ⚠️ **Atenção:** a exclusão de usuários e níveis é permanente. Confirme antes de prosseguir.

---

## 8. Config. — configurações do usuário

Clique em **Config.** no menu superior para acessar as configurações do seu perfil:

![Configurações do Usuário](img/45-config-pagina-completa.png)

### 8.1 Atualizar nome e e-mail

Edite os campos **Nome** e **E-mail** e clique em **💾 Salvar Alterações**:

![Dados do usuário](img/46-config-zoom-dados-usuario.png)

### 8.2 Alterar a senha

**Passo 1.** Clique no botão **🔑 Alterar senha**. Você será levado à página *Alterar Senha*:

![Página Alterar Senha](img/47-config-alterar-senha-pagina.png)

**Passo 2.** Informe a **Senha Atual**, a **Nova Senha** e **Confirme a Nova Senha**.

**Passo 3.** Clique em **Salvar Senha** (ou **Cancelar** para desistir).

> 🆕 Após salvar, você é levado **direto à página inicial** do seu perfil, com a confirmação *"Senha alterada com sucesso!"*. O mesmo vale para o **primeiro acesso**: definiu a senha, já entra no sistema.

---

## 9. Bloquear — bloqueio rápido de tela

Precisa se ausentar do computador sem encerrar a sessão? Clique no botão amarelo **🔒 Bloquear** no menu superior. A tela fica protegida:

![Tela bloqueada](img/48-tela-bloqueada.png)

Para voltar ao trabalho, digite sua **senha** e clique em **Desbloquear**:

![Campo de desbloqueio](img/49-tela-bloqueada-zoom-desbloquear.png)

Se preferir sair de vez, use o link **"Encerrar sessão"** logo abaixo do botão.

---

## 10. Sair do sistema

Clique em **↩ Sair** no canto direito do menu. O sistema pede confirmação:

![Confirmação de saída](img/50-sair-confirmacao.png)

- **Sair** (vermelho) — encerra a sessão e retorna à tela de login;
- **Cancelar** — permanece conectado.

Após confirmar, você volta à tela de acesso:

![Tela de login após logout](img/51-apos-logout.png)

> 💡 **Recomendação:** sempre encerre a sessão ao terminar de usar o sistema, principalmente em computadores compartilhados.

---

## 11. LGPD e Política de Privacidade

O sistema está em conformidade com a **LGPD — Lei nº 13.709/2018** e oferece acesso à Política de Privacidade em vários pontos:

- No **login**, pelo link "Política de Privacidade" (aceite obrigatório para entrar);
- No **banner azul** exibido no rodapé das páginas internas — clique em **✔ Aceitar** para registrá-lo, ou **Ver Política** para ler o documento;
- No **botão flutuante 🛡 LGPD**, no canto inferior direito de todas as páginas;
- No link **"Política de Privacidade"** do rodapé.

A janela da política resume: os dados coletados (identificação, logs de acesso e dados das reservas), a finalidade e base legal, e as medidas de segurança (senhas com bcrypt, HTTPS e proteção CSRF):

![Política de Privacidade](img/03-login-politica-privacidade.png)

---

## 12. Suporte

Em caso de dúvidas ou problemas:

- **E-mail:** suporte.cecape@scseduca.com.br
- **WhatsApp:** link disponível no rodapé do sistema

---

*Tutorial elaborado com capturas de tela reais do sistema em produção (agosto/2026).*
