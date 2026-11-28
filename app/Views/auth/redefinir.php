<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova senha - Brechó Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <p class="text-center"><a href="<?= base_url('/') ?>" class="text-decoration-none text-dark fw-bold fs-4">Brechó Online</a></p>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h3 class="text-center mb-4">Nova Senha</h3>
                        <?= $this->include('partials/flash') ?>

                        <form action="<?= base_url('redefinir-senha/' . $token) ?>" method="post">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Nova senha (mínimo 6 caracteres)</label>
                                <input type="password" name="senha" class="form-control" id="senha" minlength="6" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha_confirm" class="form-label">Confirmar nova senha</label>
                                <input type="password" name="senha_confirm" class="form-control" id="senha_confirm" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Salvar nova senha</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
