
<?php
// Inicia a sessão somente se ainda não estiver ativa.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Identifica a página atual.
$paginaAtual = basename($_SERVER['SCRIPT_NAME'] ?? '');

function navAtiva($pagina, $paginaAtual)
{
    return $pagina === $paginaAtual ? 'active' : '';
}
?>

<nav class="navbar navbar-expand-lg navbar-light navbar-explore">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="logo-explore">
                🌍 Explore<span>World</span>
            </span>

            <small class="logo-subtitle">
                VIAGENS QUE CONECTAM VOCÊ AO MUNDO
            </small>
        </a>

        <!-- MENU MOBILE -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#menuExplore"
            aria-controls="menuExplore"
            aria-expanded="false"
            aria-label="Abrir menu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuExplore">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <!-- INÍCIO -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= navAtiva('index.php', $paginaAtual) ?>"
                        href="index.php"
                    >
                        Início
                    </a>
                </li>

                <!-- HOTÉIS -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= navAtiva('hoteis.php', $paginaAtual) ?>"
                        href="hoteis.php"
                    >
                        Hotéis
                    </a>
                </li>

                <!-- PACOTES -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= navAtiva('pacotes.php', $paginaAtual) ?>"
                        href="pacotes.php"
                    >
                        Pacotes
                    </a>
                </li>

                <!-- PLANEJAR VIAGEM -->
                <li class="nav-item">
                    <a
                        class="nav-link <?= navAtiva('orcamento.php', $paginaAtual) ?>"
                        href="orcamento.php"
                    >
                        Planejar Viagem
                    </a>
                </li>

                <?php if (isset($_SESSION['usuario_id'])): ?>

                    <!-- USUÁRIO LOGADO -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= navAtiva('minhas_reservas.php', $paginaAtual) ?>"
                            href="minhas_reservas.php"
                        >
                            Minhas Reservas
                        </a>
                    </li>

                    <li class="nav-item">
                        <span class="nav-link">
                            Olá,
                            <?= htmlspecialchars(
                                $_SESSION['usuario_nome'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>!
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-login" href="logout.php">
                            Sair
                        </a>
                    </li>

                <?php else: ?>

                    <!-- USUÁRIO NÃO LOGADO -->
                    <li class="nav-item">
                        <a
                            class="nav-link <?= navAtiva('cadastro.php', $paginaAtual) ?>"
                            href="cadastro.php"
                        >
                            Cadastre-se
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="btn btn-login" href="login.php">
                            Entrar
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>

    </div>
</nav>
