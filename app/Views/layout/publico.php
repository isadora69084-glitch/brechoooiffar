<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Brechó Online') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('style.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">Brechó Online</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublico">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublico">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/') ?>">Vitrine</a></li>
                    <?php if (session()->get('logado')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('painel/produtos') ?>">Meu painel</a></li>
                    <?php endif; ?>
                </ul>
                <?php if (session()->get('logado')): ?>
                    <span class="navbar-text me-3">Olá, <?= esc(session()->get('nome')) ?></span>
                    <a href="<?= base_url('logout') ?>" class="btn btn-outline-light btn-sm">Sair</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-outline-light btn-sm me-2">Entrar</a>
                    <a href="<?= base_url('cadastro') ?>" class="btn btn-success btn-sm">Quero vender</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <?= $this->renderSection('topo') ?>

    <div class="container py-4">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('conteudo') ?>
    </div>

    <footer class="bg-dark text-white-50 text-center py-3 small">
        Brechó Online &middot; Trabalho Final de Programação III 2026
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
