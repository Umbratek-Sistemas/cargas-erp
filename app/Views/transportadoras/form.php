<?= $this->extend('layouts/main') ?>

<?= $this->section('conteudo') ?>

<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form action="<?= $transportadora ? base_url('transportadoras/atualizar/' . $transportadora['id']) : base_url('transportadoras/salvar') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nome *</label>
                <input type="text" name="nome" class="form-control" required value="<?= esc(old('nome', $transportadora['nome'] ?? '')) ?>">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Documento (CPF/CNPJ)</label>
                    <input type="text" name="documento" class="form-control" value="<?= esc(old('documento', $transportadora['documento'] ?? '')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">E-mail</label>
                    <input type="email" name="email" class="form-control" value="<?= esc(old('email', $transportadora['email'] ?? '')) ?>">
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" value="<?= esc(old('telefone', $transportadora['telefone'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Placa padrão</label>
                    <input type="text" name="placa_padrao" class="form-control" value="<?= esc(old('placa_padrao', $transportadora['placa_padrao'] ?? '')) ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Endereço</label>
                    <input type="text" name="endereco" class="form-control" value="<?= esc(old('endereco', $transportadora['endereco'] ?? '')) ?>">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Salvar</button>
                <a href="<?= base_url('transportadoras') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
