
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | ExploreWorld</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">🌍 ExploreWorld</a>
        <a href="index.php" class="btn btn-outline-light">Voltar ao início</a>
    </div>
</nav>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm p-4">
                <h2 class="text-center mb-4">Criar conta</h2>

                <form id="formCadastro">
                    <div class="mb-3">
                        <label for="nomeCadastro" class="form-label">Nome completo</label>
                        <input type="text" id="nomeCadastro"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="emailCadastro" class="form-label">E-mail</label>
                        <input type="email" id="emailCadastro"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="senhaCadastro" class="form-label">Senha</label>
                        <input type="password" id="senhaCadastro"
                               class="form-control" minlength="6" required>
                    </div>

                    <div class="mb-3">
                        <label for="confirmarSenha" class="form-label">Confirmar senha</label>
                        <input type="password" id="confirmarSenha"
                               class="form-control" minlength="6" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Cadastrar
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Já tem uma conta?
                    <a href="login.php">Entrar</a>
                </p>

                <div id="mensagemCadastro" class="mt-3"></div>
            </div>
        </div>
    </div>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
