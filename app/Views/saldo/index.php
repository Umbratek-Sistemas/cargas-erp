<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="d-flex justify-content-end mb-3">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAjuste"><i class="bi bi-sliders"></i> Ajuste de Saldo</button>
</div>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Clientes</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Nome</th><th>Saldo</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?= esc($c['nome']) ?></td>
                            <td class="<?= $c['saldo'] < 0 ? 'text-danger' : 'text-success' ?> fw-semibold">R$ <?= number_format((float) $c['saldo'], 2, ',', '.') ?></td>
                            <td class="text-end"><a href="<?= base_url('saldo/extrato/cliente/' . $c['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-list-ul"></i> Extrato</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Transportadoras</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Nome</th><th>Saldo</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($transportadoras as $t): ?>
                        <tr>
                            <td><?= esc($t['nome']) ?></td>
                            <td class="<?= $t['saldo'] < 0 ? 'text-danger' : 'text-success' ?> fw-semibold">R$ <?= number_format((float) $t['saldo'], 2, ',', '.') ?></td>
                            <td class="text-end"><a href="<?= base_url('saldo/extrato/transportadora/' . $t['id']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-list-ul"></i> Extrato</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal de ajuste manual de saldo -->
<div class="modal fade" id="modalAjuste" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<?= base_url('saldo/ajuste') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Ajuste manual de saldo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tipo</label>
                        <select name="tipo_entidade" id="ajusteTipoEntidade" class="form-select" required>
                            <option value="cliente">Cliente</option>
                            <option value="transportadora">Transportadora</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Entidade</label>
                        <select name="entidade_id" id="ajusteEntidadeCliente" class="form-select">
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= esc($c['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select name="entidade_id" id="ajusteEntidadeTransportadora" class="form-select d-none">
                            <?php foreach ($transportadoras as $t): ?>
                                <option value="<?= $t['id'] ?>"><?= esc($t['nome']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Operação</label>
                        <select name="tipo" class="form-select" required>
                            <option value="credito">Crédito (adicionar)</option>
                            <option value="debito">Débito (retirar)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Valor (R$)</label>
                        <input type="text" name="valor" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <input type="text" name="descricao" class="form-control" placeholder="Motivo do ajuste">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Alterna entre a lista de clientes/transportadoras no modal de ajuste (JS puro)
document.getElementById('ajusteTipoEntidade').addEventListener('change', function () {
    var clienteSelect = document.getElementById('ajusteEntidadeCliente');
    var transportadoraSelect = document.getElementById('ajusteEntidadeTransportadora');

    if (this.value === 'cliente') {
        clienteSelect.classList.remove('d-none');
        clienteSelect.disabled = false;
        transportadoraSelect.classList.add('d-none');
        transportadoraSelect.disabled = true;
    } else {
        transportadoraSelect.classList.remove('d-none');
        transportadoraSelect.disabled = false;
        clienteSelect.classList.add('d-none');
        clienteSelect.disabled = true;
    }
});
</script>
<?= $this->endSection() ?>
