
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | ExploreWorld</title>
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
                <h2 class="text-center mb-4">Entrar na conta</h2>

                <form id="formLogin">
                    <div class="mb-3">
                        <label for="emailLogin" class="form-label">E-mail</label>
                        <input type="email" id="emailLogin"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="senhaLogin" class="form-label">Senha</label>
                        <input type="password" id="senhaLogin"
                               class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Entrar
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Não tem uma conta?
                    <a href="cadastro.php">Cadastre-se</a>
                </p>

                <div id="mensagemLogin" class="mt-3"></div>
            </div>
        </div>
    </div>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
