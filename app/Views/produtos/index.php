<?= $this->extend('layout/painel') ?>

<?= $this->section('conteudo') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><?= eh_admin() ? 'Todos os Produtos' : 'Meus Produtos' ?></h2>
    <a href="<?= base_url('painel/produtos/novo') ?>" class="btn btn-primary">Novo Produto</a>
</div>

<form method="get" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" class="form-control" placeholder="Buscar pelo título..." value="<?= esc($busca) ?>">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">Todos os status</option>
            <?php foreach (['disponivel' => 'Disponível', 'reservado' => 'Reservado', 'vendido' => 'Vendido'] as $v => $r): ?>
                <option value="<?= $v ?>" <?= $status === $v ? 'selected' : '' ?>><?= $r ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-dark" type="submit">Filtrar</button>
        <a class="btn btn-outline-secondary" href="<?= base_url('painel/produtos') ?>">Limpar</a>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:70px">Foto</th><th>Título</th><th>Preço</th><th>Tam.</th>
                    <th>Categoria / Marca</th>
                    <?php if (eh_admin()): ?><th>Vendedor</th><?php endif; ?>
                    <th>Status</th><th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produtos)): ?>
                    <tr><td colspan="8" class="text-center">Nenhum produto encontrado.</td></tr>
                <?php else: foreach ($produtos as $p): ?>
                    <tr>
                        <td><img src="<?= esc(foto_url($p['capa_caminho']), 'attr') ?>" alt="" class="rounded" width="56" height="56" style="object-fit:cover"></td>
                        <td>
                            <a href="<?= base_url('produto/' . $p['id']) ?>" class="text-decoration-none"><?= esc($p['titulo']) ?></a>
                            <div class="small text-muted"><?= esc(rotulo_estado($p['estado_conservacao'])) ?></div>
                        </td>
                        <td class="text-nowrap"><?= preco_br($p['preco']) ?></td>
                        <td><?= esc($p['tamanho']) ?></td>
                        <td><?= esc($p['categoria_nome']) ?><div class="small text-muted"><?= esc($p['marca_nome']) ?></div></td>
                        <?php if (eh_admin()): ?><td><?= esc($p['vendedor_nome']) ?></td><?php endif; ?>
                        <td>
                            <form action="<?= base_url('painel/produtos/status/' . $p['id']) ?>" method="post" class="d-flex gap-1">
                                <?= csrf_field() ?>
                                <select name="status" class="form-select form-select-sm" style="min-width:115px" onchange="this.form.submit()">
                                    <?php foreach (['disponivel' => 'Disponível', 'reservado' => 'Reservado', 'vendido' => 'Vendido'] as $v => $r): ?>
                                        <option value="<?= $v ?>" <?= $p['status'] === $v ? 'selected' : '' ?>><?= $r ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <noscript><button class="btn btn-sm btn-outline-dark">OK</button></noscript>
                            </form>
                        </td>
                        <td class="text-nowrap">
                            <a href="<?= base_url('painel/produtos/editar/' . $p['id']) ?>" class="btn btn-sm btn-warning">Editar</a>
                            <form action="<?= base_url('painel/produtos/excluir/' . $p['id']) ?>" method="post" class="d-inline"
                                  onsubmit="return confirm('Excluir este produto e todas as suas fotos?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
        <?= $pager->links('default', 'template_pager') ?>
    </div>
</div>
<?= $this->endSection() ?>
