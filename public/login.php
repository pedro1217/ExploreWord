
<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $senha === '') {
        $mensagem = 'Preencha o e-mail e a senha corretamente.';
    } else {
        try {
            $sql = 'SELECT id, nome, email, senha, tipo
                    FROM usuarios WHERE email = ? LIMIT 1';

            $consulta = $pdo->prepare($sql);
            $consulta->execute([$email]);
            $usuario = $consulta->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                session_regenerate_id(true);

                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['usuario_tipo'] = $usuario['tipo'];

                header('Location: index.php');
                exit;
            }

            $mensagem = 'E-mail ou senha incorretos.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $mensagem = 'Erro ao realizar login. Tente novamente.';
        }
    }
}
?>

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

                <form id="formLogin" method="POST">
                    <div class="mb-3">
                        <label for="emailLogin" class="form-label">E-mail</label>
                        <input type="email" id="emailLogin" name="email"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="senhaLogin" class="form-label">Senha</label>
                        <input type="password" id="senhaLogin" name="senha"
                               class="form-control" required>
                    </div>
                    <?php if ($mensagem !== ''): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                        </div>
                        <?php endif; ?>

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
