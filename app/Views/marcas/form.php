<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<?php $editando = isset($marca); ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4"><?= $editando ? 'Editar Marca' : 'Nova Marca' ?></h3>

                <form action="<?= base_url($editando ? 'admin/marcas/atualizar/' . $marca['id'] : 'admin/marcas/salvar') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome da Marca</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= esc(old('nome', $editando ? $marca['nome'] : '')) ?>" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('admin/marcas') ?>" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
