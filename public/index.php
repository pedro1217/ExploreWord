
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ExploreWorld | Sua próxima viagem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Menu de navegação -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                🌍 ExploreWorld
            </a>

            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="hoteis.php">Hotéis</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pacotes.php">Pacotes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Entrar</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light ms-lg-3" href="cadastro.php">
                            Cadastre-se
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Apresentação -->
    <section class="hero">
        <div class="container text-center">
            <h1 class="display-4 fw-bold">
                Descubra sua próxima viagem
            </h1>
            <p class="lead">
                Encontre hotéis, destinos e pacotes turísticos
                que combinam com você.
            </p>

            <!-- Formulário de pesquisa -->
            <form class="row g-2 justify-content-center mt-4"
                  action="hoteis.php" method="GET">

                <div class="col-md-5">
                    <input type="text" name="destino"
                           class="form-control form-control-lg"
                           placeholder="Para onde você quer viajar?"
                           required>
                </div>

                <div class="col-md-2">
                    <button type="submit"
                            class="btn btn-warning btn-lg w-100">
                        Pesquisar
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Serviços -->
    <section class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Planeje sua viagem</h2>
            <p class="text-muted">
                Tudo o que você precisa em um só lugar.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h3>🏨</h3>
                        <h5>Hotéis</h5>
                        <p>Encontre hospedagens para sua viagem.</p>
                        <a href="hoteis.php"
                           class="btn btn-outline-primary">
                            Ver hotéis
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h3>✈️</h3>
                        <h5>Pacotes turísticos</h5>
                        <p>Conheça opções de viagens e passeios.</p>
                        <a href="pacotes.php"
                           class="btn btn-outline-primary">
                            Ver pacotes
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body text-center p-4">
                        <h3>💰</h3>
                        <h5>Seu orçamento</h5>
                        <p>Descubra viagens que cabem no seu bolso.</p>
                        <a href="#sobre"
                           class="btn btn-outline-primary">
                            Saiba mais
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sobre -->
    <section id="sobre" class="bg-light py-5">
        <div class="container text-center">
            <h2>Sobre o ExploreWorld</h2>
            <p>
                O ExploreWorld foi criado para facilitar o
                planejamento de viagens, reunindo hotéis,
                pacotes turísticos e recomendações por orçamento.
            </p>
        </div>
    </section>

    <!-- Rodapé -->
    <footer class="bg-dark text-white text-center py-4">
        <p class="mb-0">
            &copy; 2026 ExploreWorld - Projeto de Desenvolvimento de Sistemas
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
