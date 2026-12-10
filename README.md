# Gestão de Cargas e Transportadoras (MVP)

Sistema web para controlar cargas, clientes e transportadoras, com vínculo de notas fiscais, saldo financeiro, solicitação de retiradas e histórico completo das operações.

**Stack:** PHP 8+ · CodeIgniter 4.7 · MySQL · Bootstrap 5 · JavaScript puro

---

## Sumário

1. [Funcionalidades](#funcionalidades)
2. [Requisitos](#requisitos)
3. [Instalação](#instalação)
4. [Dados de demonstração](#dados-de-demonstração)
5. [Acesso inicial](#acesso-inicial)
6. [Fluxos principais](#fluxos-principais)
7. [Estrutura do projeto](#estrutura-do-projeto)
8. [Modelo de dados](#modelo-de-dados)
9. [Rotas](#rotas)
10. [Deploy](#deploy)
11. [Segurança](#segurança)
12. [Próximos passos](#próximos-passos)

---

## Funcionalidades

| Módulo | O que faz |
|---|---|
| **Login** | Autenticação por sessão, senha com hash (`password_hash`). Todas as rotas internas são protegidas por filtro. |
| **Dashboard** | Totais de clientes/transportadoras/cargas, cargas por status, retiradas pendentes, cargas entregues sem NF, últimas cargas e movimentações. |
| **Clientes** | CRUD com ativar/inativar e saldo exibido na listagem. |
| **Transportadoras** | CRUD com placa padrão, ativar/inativar e saldo exibido na listagem. |
| **Cargas** | Cadastro com código automático (`CRG-000001`), filtros por código/status/cliente e tela de detalhe. |
| **Status das cargas** | `pendente → coletado → em trânsito → entregue` (ou `cancelado`), com observação e histórico de cada mudança. Datas de coleta e entrega são preenchidas automaticamente. |
| **Notas fiscais** | Vincular e remover NFs por carga (número, série, chave de 44 dígitos, valor, emissão). |
| **Saldo** | Saldo por cliente e por transportadora, extrato e ajuste manual (crédito/débito). |
| **Retiradas** | Solicitação → aprovação/rejeição → confirmação de pagamento. O pagamento debita o saldo. A aprovação é bloqueada se o saldo for insuficiente. |
| **Pendências** | Painel único: cargas entregues sem NF, cargas em aberto, retiradas aguardando aprovação e aprovadas aguardando pagamento. |
| **Relatórios** | Cargas por período/status (totais de frete e peso) e financeiro por período/entidade/tipo (totais de crédito e débito). |
| **Histórico** | Linha do tempo unificada (últimos 300 eventos) de status de cargas, movimentações e retiradas. |

---

## Requisitos

- PHP 8.1 ou superior, com extensões `intl`, `mbstring`, `mysqli` e `json`
- MySQL 5.7+ ou MariaDB 10.4+
- Apache/Nginx (ou o servidor embutido `php spark serve` para desenvolvimento)

---

## Instalação

### 1. Banco de dados

```sql
CREATE DATABASE cargas_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 2. Configuração

Copie o arquivo `env` para `.env` e ajuste:

```ini
CI_ENVIRONMENT = development

app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = cargas_erp
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

> No XAMPP, use `app.baseURL = 'http://localhost/cargas_erp/public/'`.

### 3. Tabelas e usuário inicial

```bash
php spark migrate
php spark db:seed AdminSeeder
```

### 4. Subir o servidor

```bash
php spark serve
```

Acesse `http://localhost:8080`.

---

## Dados de demonstração

Para testar ou apresentar o sistema sem cadastrar tudo manualmente:

```bash
php spark db:seed DemoSeeder
```

O que é criado:

- 5 clientes e 4 transportadoras
- 10 cargas em todos os status, com histórico de status completo
- 5 notas fiscais nas cargas já entregues
- Saldos e movimentações (crédito do frete na entrega + créditos avulsos)
- 4 retiradas, uma em cada etapa: pendente, aprovada, rejeitada e paga

O seeder é idempotente: se os dados de demonstração já existirem, ele avisa e não duplica nada. Para recomeçar do zero:

```bash
php spark migrate:refresh
php spark db:seed AdminSeeder
php spark db:seed DemoSeeder
```

---

## Acesso inicial

| Campo | Valor |
|---|---|
| E-mail | `admin@cargas.com` |
| Senha | `admin123` |

**Troque essa senha antes de usar em produção.**

---

## Fluxos principais

### Ciclo de uma carga

1. Cadastrar a carga (cliente, transportadora, origem/destino, peso, frete). Ela nasce como `pendente`.
2. Atualizar o status na tela de detalhe conforme a carga avança. Cada mudança gera uma linha no histórico.
3. Vincular a(s) nota(s) fiscal(is). Cargas `entregue` sem NF aparecem em **Pendências** e no Dashboard.

### Ciclo de uma retirada

```
pendente ──aprovar──▶ aprovada ──confirmar pagamento──▶ paga
    └─────rejeitar──▶ rejeitada                           │
                                                          └─ gera movimentação de débito
```

- Aprovar exige saldo suficiente na data da aprovação.
- O débito só acontece ao **confirmar o pagamento**, dentro de uma transação.
- A movimentação criada fica vinculada à retirada (`movimentacao_id`).

### Regra de saldo

Todo lançamento de saldo passa por `MovimentacaoModel::registrar()`, que em uma única transação atualiza `saldos`, grava o extrato em `movimentacoes` (com `saldo_anterior` e `saldo_novo`) e recusa débitos que deixariam o saldo negativo. Nenhum outro ponto do sistema deve alterar `saldos` diretamente.

---

## Estrutura do projeto

```
app/
├── Config/
│   ├── Filters.php            alias do filtro "auth"
│   └── Routes.php             todas as rotas
├── Controllers/
│   ├── Auth.php               login / logout
│   ├── Dashboard.php
│   ├── Clientes.php
│   ├── Transportadoras.php
│   ├── Cargas.php             CRUD + status + notas fiscais
│   ├── Saldo.php              visão geral, extrato, ajuste manual
│   ├── Retiradas.php          solicitar, aprovar, rejeitar, pagar
│   ├── Pendencias.php
│   ├── Relatorios.php
│   └── Historico.php
├── Models/
│   ├── UserModel, ClienteModel, TransportadoraModel
│   ├── CargaModel, CargaStatusHistoricoModel, NotaFiscalModel
│   └── SaldoModel, MovimentacaoModel, RetiradaModel
├── Filters/AuthFilter.php
├── Views/                     um diretório por módulo + layouts/main.php
└── Database/
    ├── Migrations/            5 arquivos (schema completo)
    └── Seeds/                 AdminSeeder, DemoSeeder
```

---

## Modelo de dados

| Tabela | Descrição |
|---|---|
| `users` | Usuários do sistema (nome, e-mail único, senha com hash, perfil). |
| `clientes` | Cadastro de clientes. |
| `transportadoras` | Cadastro de transportadoras (inclui placa padrão). |
| `cargas` | Carga com `codigo` único, FK para cliente e transportadora, `status` (enum), peso, frete e datas. |
| `carga_status_historico` | Uma linha por mudança de status, com usuário e observação. |
| `notas_fiscais` | NFs vinculadas a uma carga (1 carga : N NFs). |
| `saldos` | Saldo atual por entidade (`cliente` ou `transportadora`), único por par tipo+id. |
| `movimentacoes` | Extrato: crédito/débito, valor, saldo anterior/novo, carga e usuário. |
| `retiradas` | Solicitações de retirada: status, aprovador, motivo de rejeição e movimentação gerada. |

`saldos`, `movimentacoes` e `retiradas` usam `tipo_entidade` + `entidade_id` para apontar para cliente ou transportadora.

---

## Rotas

Públicas: `GET /login`, `POST /login`, `GET /logout`.

Autenticadas (filtro `auth`):

| Módulo | Rotas |
|---|---|
| Dashboard | `GET /dashboard` |
| Clientes | `GET /clientes`, `/clientes/novo`, `/clientes/editar/{id}` · `POST /clientes/salvar`, `/atualizar/{id}`, `/inativar/{id}`, `/ativar/{id}` |
| Transportadoras | mesmo padrão de `/transportadoras/...` |
| Cargas | `GET /cargas`, `/cargas/novo`, `/cargas/ver/{id}`, `/cargas/editar/{id}` · `POST /cargas/salvar`, `/atualizar/{id}`, `/status/{id}`, `/{id}/notas-fiscais`, `/notas-fiscais/{id}/remover` |
| Saldo | `GET /saldo`, `/saldo/extrato/{cliente\|transportadora}/{id}` · `POST /saldo/ajuste` |
| Retiradas | `GET /retiradas`, `/retiradas/nova` · `POST /retiradas/salvar`, `/aprovar/{id}`, `/rejeitar/{id}`, `/pagar/{id}` |
| Pendências | `GET /pendencias` |
| Relatórios | `GET /relatorios`, `/relatorios/cargas`, `/relatorios/financeiro` |
| Histórico | `GET /historico` |

---

## Deploy

Hospedagem compartilhada (ex.: Hostinger):

1. Envie o projeto e aponte o domínio/subdomínio para a pasta `public/` (document root).
2. Crie o `.env` com `CI_ENVIRONMENT = production`, `app.baseURL` com a URL final (terminando em `/`) e os dados do banco.
3. Rode `php spark migrate` e `php spark db:seed AdminSeeder` por SSH. Sem SSH, importe o schema manualmente a partir das migrations.
4. Garanta permissão de escrita em `writable/`.
5. Troque a senha do admin.

---

## Segurança

- Troque a senha padrão do admin antes de publicar.
- Em produção, use `CI_ENVIRONMENT = production` para não expor erros detalhados.
- Os formulários já enviam o token (`csrf_field()`), mas o filtro CSRF global vem **desativado** (linha `// 'csrf'` em `app/Config/Filters.php`, em `$globals['before']`). Descomente-a antes de publicar.
- O campo `role` existe em `users`, mas ainda não restringe nenhuma ação: hoje qualquer usuário logado pode aprovar retiradas e ajustar saldo.

---

## Próximos passos

- Perfis e permissões (quem aprova retirada, quem ajusta saldo).
- Upload do XML/PDF da NF-e.
- Paginação nas listagens.
- Exportação dos relatórios em PDF/Excel.
- CRUD de usuários e troca de senha pela interface.
- Notificações por e-mail em aprovações e rejeições.
