<?= $this->extend('layout/publico') ?>

<?= $this->section('topo') ?>
<section class="hero-brecho text-center py-5">
    <div class="container">
        <h1 class="fw-bold">Brechó Online</h1>
        <p class="lead mb-0">Roupas, calçados e acessórios seminovos de vendedores de verdade.</p>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('conteudo') ?>
<form method="get" action="<?= base_url('/') ?>" class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Buscar pelo título..." value="<?= esc($filtros['busca']) ?>">
            </div>
            <div class="col-6 col-md-2">
                <select name="categoria" class="form-select">
                    <option value="">Categoria</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int) $filtros['categoria'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="marca" class="form-select">
                    <option value="">Marca</option>
                    <?php foreach ($marcas as $m): ?>
                        <option value="<?= $m['id'] ?>" <?= (int) $filtros['marca'] === (int) $m['id'] ? 'selected' : '' ?>><?= esc($m['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="tamanho" class="form-select">
                    <option value="">Tamanho</option>
                    <?php foreach ($tamanhos as $t): ?>
                        <option value="<?= esc($t, 'attr') ?>" <?= $filtros['tamanho'] === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="estado" class="form-select">
                    <option value="">Estado</option>
                    <?php foreach (['novo' => 'Novo', 'seminovo' => 'Seminovo', 'usado' => 'Usado'] as $val => $rot): ?>
                        <option value="<?= $val ?>" <?= $filtros['estado'] === $val ? 'selected' : '' ?>><?= $rot ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="ordem" class="form-select">
                    <option value="recentes" <?= $filtros['ordem'] === 'recentes' ? 'selected' : '' ?>>Mais recentes</option>
                    <option value="menor_preco" <?= $filtros['ordem'] === 'menor_preco' ? 'selected' : '' ?>>Menor preço</option>
                    <option value="maior_preco" <?= $filtros['ordem'] === 'maior_preco' ? 'selected' : '' ?>>Maior preço</option>
                </select>
            </div>
            <div class="col-md-8 d-flex gap-2">
                <button class="btn btn-dark" type="submit">Filtrar</button>
                <a class="btn btn-outline-secondary" href="<?= base_url('/') ?>">Limpar</a>
            </div>
        </div>
    </div>
</form>

<?php if (empty($produtos)): ?>
    <div class="alert alert-warning text-center">Nenhum produto encontrado com esses filtros.</div>
<?php else: ?>
    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($produtos as $p): ?>
            <div class="col">
                <a href="<?= base_url('produto/' . $p['id']) ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm produto-card">
                        <div class="position-relative">
                            <img src="<?= esc(foto_url($p['capa_caminho']), 'attr') ?>" alt="<?= esc($p['titulo'], 'attr') ?>" class="card-img-top produto-img">
                            <?php if ($p['status'] === 'reservado'): // RN02 ?>
                                <span class="badge bg-warning text-dark produto-selo">Reservado</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title mb-1"><?= esc($p['titulo']) ?></h6>
                            <div class="fw-bold text-success"><?= preco_br($p['preco']) ?></div>
                            <div class="small text-muted">Tam. <?= esc($p['tamanho']) ?> &middot; <?= esc($p['marca_nome']) ?></div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="mt-4"><?= $pager->links('default', 'template_pager') ?></div>
<?php endif; ?>
<?= $this->endSection() ?>
