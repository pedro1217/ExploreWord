
<?php
require_once __DIR__ . '/../config/conexao.php';

$mensagem = '';
$tipoMensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Informe um nome e e-mail válidos.';
        $tipoMensagem = 'danger';
    } elseif (strlen($senha) < 8) {
        $mensagem = 'A senha deve ter pelo menos 8 caracteres.';
        $tipoMensagem = 'danger';
    } elseif ($senha !== $confirmar) {
        $mensagem = 'As senhas não coincidem.';
        $tipoMensagem = 'danger';
    } else {
        try {
            $consulta = $pdo->prepare(
                'SELECT id FROM usuarios WHERE email = ?'
            );
            $consulta->execute([$email]);

            if ($consulta->fetch()) {
                $mensagem = 'Este e-mail já está cadastrado.';
                $tipoMensagem = 'danger';
            } else {
                $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

                $sql = 'INSERT INTO usuarios (nome, email, senha)
                        VALUES (?, ?, ?)';

                $cadastro = $pdo->prepare($sql);
                $cadastro->execute([$nome, $email, $senhaHash]);

                $mensagem = 'Cadastro realizado com sucesso!';
                $tipoMensagem = 'success';
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $mensagem = 'Não foi possível realizar o cadastro.';
            $tipoMensagem = 'danger';
        }
    }
}
?>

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

                <form id="formCadastro" method="POST">
                    <div class="mb-3">
                        <label for="nomeCadastro" class="form-label">Nome completo</label>
                        <input type="text"
                        id="nomeCadastro"
                        name="nome"
                        class="form-control"
                        required>
                    </div>

                    <div class="mb-3">
                        <label for="emailCadastro" class="form-label">E-mail</label>
                        <input type="email"
                         id="emailCadastro"
                         name="email"
                         class="form-control"
                         required>
                    </div>

                    <div class="mb-3">
                        <label for="senhaCadastro" class="form-label">Senha</label>
                        <input type="password" 
                        id="senhaCadastro"
                        name="senha"
                        class="form-control"
                        minlength="8" 
                        required>
                    </div>

                    <div class="mb-3">
                        <label for="confirmarSenha" class="form-label">Confirmar senha</label>
                        <input type="password" 
                        id="confirmarSenha"
                        name="confirmar senha"
                        class="form-control"
                        minlength="8" 
                        required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Cadastrar
                    </button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Já tem uma conta?
                    <a href="login.php">Entrar</a>
                </p>
                
                <?php if ($mensagem !== ''): ?>
                    <div class="alert alert-<?= $tipoMensagem ?> mt-3">
                        <?= htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8') ?>
                    </div> 
                    <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
