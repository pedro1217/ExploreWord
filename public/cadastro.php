
<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';

$mensagem = '';
$tipoMensagem = '';

$nome = '';
$email = '';

// Token de segurança do formulário
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar($valor)
{
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Processamento do cadastro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $mensagem = 'Solicitação inválida. Atualize a página.';
        $tipoMensagem = 'danger';

    } elseif (
        $nome === '' ||
        mb_strlen($nome, 'UTF-8') > 150 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 254
    ) {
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
            // Verifica se o e-mail já existe
            $consulta = $pdo->prepare(
                'SELECT id FROM usuarios WHERE email = ? LIMIT 1'
            );

            $consulta->execute([$email]);

            if ($consulta->fetch()) {
                $mensagem = 'Este e-mail já está cadastrado.';
                $tipoMensagem = 'danger';

            } else {
                // Criptografa a senha
                $senhaHash = password_hash(
                    $senha,
                    PASSWORD_DEFAULT
                );

                // Cadastra o usuário
                $sql = '
                    INSERT INTO usuarios (nome, email, senha)
                    VALUES (?, ?, ?)
                ';

                $cadastro = $pdo->prepare($sql);

                $cadastro->execute([
                    $nome,
                    $email,
                    $senhaHash
                    ]);

                $mensagem = 'Cadastro realizado com sucesso!';
                $tipoMensagem = 'success';

                // Limpa os campos após o cadastro
                $nome = '';
                $email = '';

                // Renova o token
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Cadastro | ExploreWorld</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>


<?php require __DIR__ . '/includes/navbar.php'; ?>


<!-- CONTEÚDO -->
<main class="cadastro-pagina">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="cadastro-card">

                    <!-- CABEÇALHO -->
                    <div class="cadastro-cabecalho">

                        <span class="cadastro-etiqueta">
                            COMECE SUA JORNADA
                        </span>

                        <h1>
                            Crie sua <span>conta</span>
                        </h1>

                        <p>
                            Cadastre-se no ExploreWorld e comece
                            a planejar sua próxima viagem.
                        </p>

                    </div>

                    <!-- MENSAGENS -->
                    <?php if ($mensagem !== ''): ?>

                        <div
                            class="alert alert-<?= escapar($tipoMensagem) ?>"
                            role="alert"
                        >
                            <?= escapar($mensagem) ?>

                            <?php if ($tipoMensagem === 'success'): ?>
                                <div class="mt-2">
                                    <a href="login.php" class="alert-link">
                                        Fazer login
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>

                    <?php endif; ?>

                    <!-- FORMULÁRIO -->
                    <form id="formCadastro" method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= escapar($_SESSION['csrf_token']) ?>"
                        >

                        <!-- NOME -->
                        <div class="mb-3">

                            <label
                                for="nomeCadastro"
                                class="form-label"
                            >
                                Nome completo
                            </label>

                            <input
                                type="text"
                                id="nomeCadastro"
                                name="nome"
                                class="form-control"
                                placeholder="Digite seu nome completo"
                                autocomplete="name"
                                maxlength="150"
                                value="<?= escapar($nome) ?>"
                                required
                            >

                        </div>

                        <!-- E-MAIL -->
                        <div class="mb-3">

                            <label
                                for="emailCadastro"
                                class="form-label"
                            >
                                E-mail
                            </label>

                            <input
                                type="email"
                                id="emailCadastro"
                                name="email"
                                class="form-control"
                                placeholder="seuemail@exemplo.com"
                                autocomplete="email"
                                maxlength="254"
                                value="<?= escapar($email) ?>"
                                required
                            >

                        </div>

                        
<!-- SENHA -->
<div class="mb-3">

    <label for="senhaCadastro" class="form-label">
        Senha
    </label>

    <div class="position-relative">

        <input
            type="password"
            id="senhaCadastro"
            name="senha"
            class="form-control pe-5"
            placeholder="Mínimo de 8 caracteres"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <button
            type="button"
            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary toggle-senha"
            data-target="senhaCadastro"
            aria-label="Mostrar senha"
            aria-controls="senhaCadastro"
        >
            <i class="bi bi-eye"></i>
        </button>

    </div>

</div>

<!-- CONFIRMAR SENHA -->
<div class="mb-4">

    <label for="confirmarSenha" class="form-label">
        Confirmar senha
    </label>

    <div class="position-relative">

        <input
            type="password"
            id="confirmarSenha"
            name="confirmar_senha"
            class="form-control pe-5"
            placeholder="Digite sua senha novamente"
            autocomplete="new-password"
            minlength="8"
            required
        >

        <button
            type="button"
            class="btn position-absolute top-50 end-0 translate-middle-y border-0 bg-transparent text-secondary toggle-senha"
            data-target="confirmarSenha"
            aria-label="Mostrar confirmação de senha"
            aria-controls="confirmarSenha"
        >
            <i class="bi bi-eye"></i>
        </button>

    </div>

</div>


                        <!-- BOTÃO -->
                        <button
                            type="submit"
                            class="btn btn-primary w-100 btn-cadastrar"
                        >
                            Criar minha conta
                        </button>

                    </form>

                    <p class="cadastro-login">
                        Já tem uma conta?
                        <a href="login.php">Entrar</a>
                    </p>

                </div>

            </div>
        </div>
    </div>

</main>


<script>
    document.querySelectorAll('.toggle-senha').forEach(function (botao) {

        botao.addEventListener('click', function () {

            const campo = document.getElementById(
                botao.dataset.target
            );

            const icone = botao.querySelector('i');

            const mostrar = campo.type === 'password';

            campo.type = mostrar ? 'text' : 'password';

            icone.classList.toggle('bi-eye', !mostrar);
            icone.classList.toggle('bi-eye-slash', mostrar);

            const descricao = campo.id === 'confirmarSenha'
                ? 'confirmação de senha'
                : 'senha';

            botao.setAttribute(
                'aria-label',
                (mostrar ? 'Ocultar ' : 'Mostrar ') + descricao
            );

        });

    });
</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
