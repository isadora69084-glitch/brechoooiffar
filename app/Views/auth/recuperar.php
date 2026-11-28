<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar senha - Brechó Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <p class="text-center"><a href="<?= base_url('/') ?>" class="text-decoration-none text-dark fw-bold fs-4">Brechó Online</a></p>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Recuperar Senha</h3>
                        <?= $this->include('partials/flash') ?>
                        <p class="text-muted">Informe seu e-mail e enviaremos um link para criar uma nova senha.</p>

                        <form action="<?= base_url('recuperar-senha') ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" id="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Enviar link</button>
                        </form>
                        <div class="text-center mt-3"><a href="<?= base_url('login') ?>">Voltar ao login</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
