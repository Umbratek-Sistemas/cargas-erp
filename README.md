# Cargo & Carrier Management (MVP)

Web system to manage cargo, clients and carriers, with invoice (NF) linking, financial balances, withdrawal requests and a complete operations history.

**Stack:** PHP 8+ · CodeIgniter 4.7 · MySQL · Bootstrap 5 · Vanilla JavaScript

> Versão em português: [README.md](README.md)

---

## Table of contents

1. [Features](#features)
2. [Requirements](#requirements)
3. [Installation](#installation)
4. [Demo data](#demo-data)
5. [Initial access](#initial-access)
6. [Main workflows](#main-workflows)
7. [Project structure](#project-structure)
8. [Data model](#data-model)
9. [Routes](#routes)
10. [Deployment](#deployment)
11. [Security](#security)
12. [Next steps](#next-steps)

---

## Features

| Module | What it does |
|---|---|
| **Login** | Session-based authentication, hashed passwords (`password_hash`). All internal routes are protected by a filter. |
| **Dashboard** | Totals for clients/carriers/cargo, cargo by status, pending withdrawals, delivered cargo without an invoice, latest cargo and transactions. |
| **Clients** | CRUD with activate/deactivate and balance shown in the list. |
| **Carriers** | CRUD with default plate, activate/deactivate and balance shown in the list. |
| **Cargo** | Registration with automatic code (`CRG-000001`), filters by code/status/client and a detail page. |
| **Cargo status** | `pending → collected → in transit → delivered` (or `canceled`), with a note and a history of every change. Pickup and delivery dates are filled in automatically. |
| **Invoices (NF)** | Link and remove invoices per cargo (number, series, 44-digit access key, amount, issue date). |
| **Balance** | Balance per client and per carrier, statement and manual adjustment (credit/debit). |
| **Withdrawals** | Request → approve/reject → confirm payment. Payment debits the balance. Approval is blocked if the balance is insufficient. |
| **Pending items** | A single panel: delivered cargo without an invoice, open cargo, withdrawals awaiting approval and approved ones awaiting payment. |
| **Reports** | Cargo by period/status (freight and weight totals) and financial by period/entity/type (credit and debit totals). |
| **History** | Unified timeline (last 300 events) of cargo status changes, transactions and withdrawals. |

---

## Requirements

- PHP 8.1 or higher, with the `intl`, `mbstring`, `mysqli` and `json` extensions
- MySQL 5.7+ or MariaDB 10.4+
- Apache/Nginx (or the built-in `php spark serve` server for development)

---

## Installation

### 1. Database

```sql
CREATE DATABASE cargas_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

### 2. Configuration

Copy the `env` file to `.env` and adjust it:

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

> On XAMPP, use `app.baseURL = 'http://localhost/cargas_erp/public/'`.

### 3. Tables and initial user

```bash
php spark migrate
php spark db:seed AdminSeeder
```

### 4. Start the server

```bash
php spark serve
```

Open `http://localhost:8080`.

---

## Demo data

To test or present the system without entering everything by hand:

```bash
php spark db:seed DemoSeeder
```

What gets created:

- 5 clients and 4 carriers
- 10 cargo records in every status, with a full status history
- 5 invoices on the already delivered cargo
- Balances and transactions (freight credited on delivery + extra credits)
- 4 withdrawals, one at each stage: pending, approved, rejected and paid

The seeder is idempotent: if the demo data already exists, it says so and does not duplicate anything. To start over from scratch:

```bash
php spark migrate:refresh
php spark db:seed AdminSeeder
php spark db:seed DemoSeeder
```

---

## Initial access

| Field | Value |
|---|---|
| Email | `admin@cargas.com` |
| Password | `admin123` |

**Change this password before using it in production.**

---

## Main workflows

### Cargo lifecycle

1. Register the cargo (client, carrier, origin/destination, weight, freight). It starts as `pending`.
2. Update the status on the detail page as the cargo progresses. Each change adds a row to the history.
3. Link the invoice(s). `delivered` cargo without an invoice shows up under **Pending items** and on the Dashboard.

### Withdrawal lifecycle

```
pending ──approve──▶ approved ──confirm payment──▶ paid
    └─────reject──▶ rejected                          │
                                                      └─ creates a debit transaction
```

- Approving requires enough balance at the time of approval.
- The debit only happens when **payment is confirmed**, inside a database transaction.
- The resulting transaction is linked to the withdrawal (`movimentacao_id`).

### Balance rule

Every balance change goes through `MovimentacaoModel::registrar()`, which in a single transaction updates `saldos`, writes the statement to `movimentacoes` (with `saldo_anterior` and `saldo_novo`) and refuses debits that would make the balance negative. No other part of the system should change `saldos` directly.

---

## Project structure

```
app/
├── Config/
│   ├── Filters.php            "auth" filter alias
│   └── Routes.php             all routes
├── Controllers/
│   ├── Auth.php               login / logout
│   ├── Dashboard.php
│   ├── Clientes.php
│   ├── Transportadoras.php
│   ├── Cargas.php             CRUD + status + invoices
│   ├── Saldo.php              overview, statement, manual adjustment
│   ├── Retiradas.php          request, approve, reject, pay
│   ├── Pendencias.php
│   ├── Relatorios.php
│   └── Historico.php
├── Models/
│   ├── UserModel, ClienteModel, TransportadoraModel
│   ├── CargaModel, CargaStatusHistoricoModel, NotaFiscalModel
│   └── SaldoModel, MovimentacaoModel, RetiradaModel
├── Filters/AuthFilter.php
├── Views/                     one directory per module + layouts/main.php
└── Database/
    ├── Migrations/            5 files (full schema)
    └── Seeds/                 AdminSeeder, DemoSeeder
```

Class, table and route names are in Portuguese (`Clientes` = clients, `Transportadoras` = carriers, `Cargas` = cargo, `Retiradas` = withdrawals, `Pendencias` = pending items, `Relatorios` = reports, `Historico` = history).

---

## Data model

| Table | Description |
|---|---|
| `users` | System users (name, unique email, hashed password, role). |
| `clientes` | Client records. |
| `transportadoras` | Carrier records (includes default plate). |
| `cargas` | Cargo with a unique `codigo`, FKs to client and carrier, `status` (enum), weight, freight and dates. |
| `carga_status_historico` | One row per status change, with user and note. |
| `notas_fiscais` | Invoices linked to a cargo (1 cargo : N invoices). |
| `saldos` | Current balance per entity (`cliente` or `transportadora`), unique per type+id pair. |
| `movimentacoes` | Statement: credit/debit, amount, previous/new balance, cargo and user. |
| `retiradas` | Withdrawal requests: status, approver, rejection reason and the transaction generated. |

`saldos`, `movimentacoes` and `retiradas` use `tipo_entidade` + `entidade_id` to point to either a client or a carrier.

---

## Routes

Public: `GET /login`, `POST /login`, `GET /logout`.

Authenticated (`auth` filter):

| Module | Routes |
|---|---|
| Dashboard | `GET /dashboard` |
| Clients | `GET /clientes`, `/clientes/novo`, `/clientes/editar/{id}` · `POST /clientes/salvar`, `/atualizar/{id}`, `/inativar/{id}`, `/ativar/{id}` |
| Carriers | same pattern under `/transportadoras/...` |
| Cargo | `GET /cargas`, `/cargas/novo`, `/cargas/ver/{id}`, `/cargas/editar/{id}` · `POST /cargas/salvar`, `/atualizar/{id}`, `/status/{id}`, `/{id}/notas-fiscais`, `/notas-fiscais/{id}/remover` |
| Balance | `GET /saldo`, `/saldo/extrato/{cliente\|transportadora}/{id}` · `POST /saldo/ajuste` |
| Withdrawals | `GET /retiradas`, `/retiradas/nova` · `POST /retiradas/salvar`, `/aprovar/{id}`, `/rejeitar/{id}`, `/pagar/{id}` |
| Pending items | `GET /pendencias` |
| Reports | `GET /relatorios`, `/relatorios/cargas`, `/relatorios/financeiro` |
| History | `GET /historico` |

---

## Deployment

Shared hosting (e.g. Hostinger):

1. Upload the project and point the domain/subdomain to the `public/` folder (document root).
2. Create the `.env` with `CI_ENVIRONMENT = production`, `app.baseURL` set to the final URL (ending in `/`) and the database credentials.
3. Run `php spark migrate` and `php spark db:seed AdminSeeder` over SSH. Without SSH, import the schema manually from the migrations.
4. Make sure `writable/` is writable.
5. Change the admin password.

---

## Security

- Change the default admin password before going live.
- In production, use `CI_ENVIRONMENT = production` so detailed errors are not exposed.
- The forms already send the token (`csrf_field()`), but the global CSRF filter ships **disabled** (the `// 'csrf'` line in `app/Config/Filters.php`, inside `$globals['before']`). Uncomment it before going live.
- The `role` field exists in `users` but does not restrict any action yet: today any logged-in user can approve withdrawals and adjust balances.

---

## Next steps

- Roles and permissions (who approves withdrawals, who adjusts balances).
- Upload of the NF-e XML/PDF.
- Pagination on list pages.
- Export of reports to PDF/Excel.
- User CRUD and password change from the UI.
- Email notifications on approvals and rejections.
