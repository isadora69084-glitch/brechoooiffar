<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-4">Meu Perfil</h3>
                <form action="<?= base_url('painel/perfil/atualizar') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="nome">Nome</label>
                        <input type="text" class="form-control" id="nome" name="nome" value="<?= esc(old('nome', $usuario['nome'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">E-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= esc(old('email', $usuario['email'])) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="telefone">Telefone (WhatsApp)</label>
                        <input type="text" class="form-control" id="telefone" name="telefone" value="<?= esc(old('telefone', $usuario['telefone'])) ?>" required>
                    </div>
                    <hr>
                    <p class="text-muted mb-2">Preencha somente se quiser trocar a senha.</p>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="senha">Nova senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" minlength="6" autocomplete="new-password">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="senha_confirm">Confirmar nova senha</label>
                            <input type="password" class="form-control" id="senha_confirm" name="senha_confirm" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?= base_url('painel/produtos') ?>" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
