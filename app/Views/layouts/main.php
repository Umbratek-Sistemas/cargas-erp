<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Sistema') ?> · Gestão de Cargas</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: #1e2a3a;
            width: 240px;
        }
        .sidebar .nav-link {
            color: #b8c2cc;
            padding: .6rem 1rem;
            border-radius: .375rem;
            font-size: .92rem;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #2d3f56;
            color: #fff;
        }
        .sidebar .nav-link i { width: 1.3rem; display: inline-block; }
        .sidebar-brand {
            color: #fff;
            font-weight: 600;
            padding: 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .content-wrapper { flex: 1; min-width: 0; }
        .badge-status-pendente { background: #6c757d; }
        .badge-status-coletado { background: #0d6efd; }
        .badge-status-em_transito { background: #fd7e14; }
        .badge-status-entregue { background: #198754; }
        .badge-status-cancelado { background: #dc3545; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar d-flex flex-column">
        <div class="sidebar-brand">
            <i class="bi bi-truck"></i> Gestão de Cargas
        </div>
        <div class="nav flex-column p-2 gap-1">
            <a class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'clientes') ? 'active' : '' ?>" href="<?= base_url('clientes') ?>"><i class="bi bi-people"></i> Clientes</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'transportadoras') ? 'active' : '' ?>" href="<?= base_url('transportadoras') ?>"><i class="bi bi-truck-front"></i> Transportadoras</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'cargas') ? 'active' : '' ?>" href="<?= base_url('cargas') ?>"><i class="bi bi-box-seam"></i> Cargas</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'saldo') ? 'active' : '' ?>" href="<?= base_url('saldo') ?>"><i class="bi bi-wallet2"></i> Saldo</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'retiradas') ? 'active' : '' ?>" href="<?= base_url('retiradas') ?>"><i class="bi bi-cash-coin"></i> Retiradas</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'pendencias') ? 'active' : '' ?>" href="<?= base_url('pendencias') ?>"><i class="bi bi-exclamation-triangle"></i> Pendências</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'relatorios') ? 'active' : '' ?>" href="<?= base_url('relatorios') ?>"><i class="bi bi-bar-chart"></i> Relatórios</a>
            <a class="nav-link <?= str_starts_with(uri_string(), 'historico') ? 'active' : '' ?>" href="<?= base_url('historico') ?>"><i class="bi bi-clock-history"></i> Histórico</a>
        </div>
        <div class="mt-auto p-3 border-top border-secondary-subtle">
            <div class="text-white-50 small mb-2"><i class="bi bi-person-circle"></i> <?= esc(session()->get('user_name') ?? '') ?></div>
            <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Sair</a>
        </div>
    </nav>

    <div class="content-wrapper">
        <nav class="navbar navbar-light bg-white border-bottom px-4 py-3">
            <span class="h5 mb-0"><?= esc($titulo ?? '') ?></span>
        </nav>

        <main class="p-4">
            <?php if (session()->getFlashdata('sucesso')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('sucesso')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('erro')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= esc(session()->getFlashdata('erro')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('erros')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('erros') as $erro): ?>
                            <li><?= esc($erro) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('conteudo') ?>
        </main>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
