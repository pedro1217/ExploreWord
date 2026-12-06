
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>


<?php require __DIR__ . '/includes/navbar.php'; ?>


<main class="login-pagina">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="login-card">

                    <div class="login-cabecalho">
                        <span class="login-etiqueta">
                            BEM-VINDO DE VOLTA
                        </span>

                        <h1>Entre na sua <span>conta</span></h1>

                        <p>
                            Acesse sua conta e continue
                            planejando sua próxima viagem.
                        </p>
                    </div>

                    <form id="formLogin" method="POST">

                        <div class="mb-3">
                            <label for="emailLogin" class="form-label">
                                E-mail
                            </label>

                            <input
                                type="email"
                                id="emailLogin"
                                name="email"
                                class="form-control"
                                placeholder="seuemail@exemplo.com"
                                autocomplete="email"
                                value="<?= htmlspecialchars(
                                    $_POST['email'] ?? '',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                                required
                            >
                        </div>

                        
<div class="mb-4">
    <label for="senhaLogin" class="form-label">
        Senha
    </label>

    <div class="position-relative">
        <input
            type="password"
            id="senhaLogin"
            name="senha"
            class="form-control pe-5"
            placeholder="Digite sua senha"
            autocomplete="current-password"
            required
        >

        <button
            type="button"
            id="toggleSenha"
            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary"
            aria-label="Mostrar senha"
            aria-controls="senhaLogin"
        >
            <i class="bi bi-eye" id="iconeSenha"></i>
        </button>
    </div>
</div>


                        <?php if ($mensagem !== ''): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars(
                                    $mensagem,
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </div>
                        <?php endif; ?>

                        <button
                            type="submit"
                            class="btn btn-primary w-100 btn-entrar"
                        >
                            Entrar na conta
                        </button>

                    </form>

                    <div id="mensagemLogin" class="mt-3"></div>

                    <p class="login-cadastro">
                        Ainda não tem uma conta?
                        <a href="cadastro.php">Cadastre-se</a>
                    </p>

                </div>

            </div>
        </div>
    </div>
</main>


<script>
    const senhaLogin = document.getElementById('senhaLogin');
    const toggleSenha = document.getElementById('toggleSenha');
    const iconeSenha = document.getElementById('iconeSenha');

    toggleSenha.addEventListener('click', function () {
        const mostrar = senhaLogin.type === 'password';

        senhaLogin.type = mostrar ? 'text' : 'password';

        iconeSenha.classList.toggle('bi-eye', !mostrar);
        iconeSenha.classList.toggle('bi-eye-slash', mostrar);

        toggleSenha.setAttribute(
            'aria-label',
            mostrar ? 'Ocultar senha' : 'Mostrar senha'
        );
    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
