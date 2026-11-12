
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pacotes Turísticos | ExploreWorld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            🌍 ExploreWorld
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="hoteis.php">Hotéis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="pacotes.php">Pacotes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">Entrar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="container py-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold">Pacotes turísticos</h1>
        <p class="text-muted">
            Encontre uma viagem que combine com seus planos.
        </p>
    </div>

    <div class="row justify-content-center mb-5">
        <div class="col-md-7">
            <input type="text" id="buscarPacote"
                   class="form-control form-control-lg"
                   placeholder="Pesquisar pacote ou destino...">
        </div>
    </div>

    <div class="row g-4" id="listaPacotes">

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1483729558449-99ef09a8c325?w=800"
                     class="card-img-top" alt="Paisagem do Rio de Janeiro">
                <div class="card-body">
                    <h5 class="card-title">Rio de Janeiro</h5>
                    <p class="text-muted">Rio de Janeiro - RJ</p>
                    <p>4 dias de viagem com hospedagem e passeio turístico.</p>
                    <h5 class="text-primary">R$ 1.200 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=1"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=800"
                     class="card-img-top" alt="Paisagem turística">
                <div class="card-body">
                    <h5 class="card-title">Gramado</h5>
                    <p class="text-muted">Gramado - RS</p>
                    <p>3 dias de viagem com hospedagem e passeio pela cidade.</p>
                    <h5 class="text-primary">R$ 950 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=2"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 pacote-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800"
                     class="card-img-top" alt="Praia tropical">
                <div class="card-body">
                    <h5 class="card-title">Porto Seguro</h5>
                    <p class="text-muted">Porto Seguro - BA</p>
                    <p>5 dias de viagem com hospedagem e atividades turísticas.</p>
                    <h5 class="text-primary">R$ 1.500 / pessoa</h5>
                    <a href="reserva.php?tipo=pacote&id=3"
                       class="btn btn-primary w-100">
                        Ver pacote
                    </a>
                </div>
            </div>
        </div>

    </div>

    <p id="semPacotes" class="text-center text-muted mt-4 d-none">
        Nenhum pacote encontrado.
    </p>
</section>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">
        &copy; 2026 ExploreWorld - Projeto de Desenvolvimento de Sistemas
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
