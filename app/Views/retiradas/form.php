<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <form action="<?= base_url('retiradas/salvar') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Tipo</label>
                <select name="tipo_entidade" id="tipoEntidade" class="form-select" required>
                    <option value="cliente">Cliente</option>
                    <option value="transportadora">Transportadora</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Entidade</label>
                <select name="entidade_id" id="entidadeCliente" class="form-select">
                    <?php foreach ($clientes as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= esc($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="entidade_id" id="entidadeTransportadora" class="form-select d-none">
                    <?php foreach ($transportadoras as $t): ?>
                        <option value="<?= $t['id'] ?>"><?= esc($t['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Valor (R$) *</label>
                <input type="text" name="valor" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Observação</label>
                <textarea name="observacao" class="form-control" rows="2"></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Solicitar</button>
                <a href="<?= base_url('retiradas') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('tipoEntidade').addEventListener('change', function () {
    var clienteSelect = document.getElementById('entidadeCliente');
    var transportadoraSelect = document.getElementById('entidadeTransportadora');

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
