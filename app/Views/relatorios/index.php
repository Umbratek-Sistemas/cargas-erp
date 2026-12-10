<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-box-seam"></i> Relatório de Cargas</h5>
                <p class="text-muted small">Cargas por período e status, com totais de frete e peso transportado.</p>
                <a href="<?= base_url('relatorios/cargas') ?>" class="btn btn-primary btn-sm">Acessar</a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-body">
                <h5><i class="bi bi-wallet2"></i> Relatório Financeiro</h5>
                <p class="text-muted small">Movimentações de crédito e débito por entidade e período.</p>
                <a href="<?= base_url('relatorios/financeiro') ?>" class="btn btn-primary btn-sm">Acessar</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
