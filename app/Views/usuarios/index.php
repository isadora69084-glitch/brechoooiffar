<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestão de Usuários</h2>
    <a href="<?= base_url('admin/usuarios/novo') ?>" class="btn btn-primary">Novo Usuário</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Tipo</th><th>Produtos</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= $u['id'] ?></td>
                        <td><?= esc($u['nome']) ?></td>
                        <td><?= esc($u['email']) ?></td>
                        <td><?= esc($u['telefone']) ?></td>
                        <td><span class="badge bg-<?= $u['tipo'] === 'admin' ? 'dark' : 'info text-dark' ?>"><?= esc($u['tipo']) ?></span></td>
                        <td><span class="badge bg-secondary"><?= (int) $u['total_produtos'] ?></span></td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('admin/usuarios/editar/' . $u['id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <?php if ((int) $u['id'] !== (int) session()->get('id')): // RN07 ?>
                                <form action="<?= base_url('admin/usuarios/excluir/' . $u['id']) ?>" method="post" class="d-inline"
                                      onsubmit="return confirm('Excluir este usuário?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
