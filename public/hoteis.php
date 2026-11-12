
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotéis | ExploreWorld</title>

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
                    <a class="nav-link active" href="hoteis.php">Hotéis</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pacotes.php">Pacotes</a>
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
        <h1 class="fw-bold">Encontre seu hotel ideal</h1>
        <p class="text-muted">
            Confira nossas opções de hospedagem.
        </p>
    </div>

    <!-- Pesquisa -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-7">
            <input type="text" id="buscarHotel"
                   class="form-control form-control-lg"
                   placeholder="Pesquisar por hotel ou destino...">
        </div>
    </div>

    <!-- Lista de hotéis -->
    <div class="row g-4" id="listaHoteis">

        <div class="col-md-4 hotel-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=800"
                     class="card-img-top" alt="Hotel">
                <div class="card-body">
                    <h5 class="card-title">Hotel Paraíso</h5>
                    <p class="text-muted">Rio de Janeiro - RJ</p>
                    <p>Acomodações confortáveis perto da praia.</p>
                    <h5 class="text-primary">R$ 350 / noite</h5>
                    <a href="reserva.php" class="btn btn-primary w-100">
                        Reservar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 hotel-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800"
                     class="card-img-top" alt="Hotel">
                <div class="card-body">
                    <h5 class="card-title">Hotel Montanhas</h5>
                    <p class="text-muted">Gramado - RS</p>
                    <p>Uma experiência aconchegante na serra.</p>
                    <h5 class="text-primary">R$ 420 / noite</h5>
                    <a href="reserva.php" class="btn btn-primary w-100">
                        Reservar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4 hotel-card">
            <div class="card h-100 shadow-sm">
                <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=800"
                     class="card-img-top" alt="Hotel">
                <div class="card-body">
                    <h5 class="card-title">Resort Sol Nascente</h5>
                    <p class="text-muted">Porto Seguro - BA</p>
                    <p>Descanso e lazer para toda a família.</p>
                    <h5 class="text-primary">R$ 500 / noite</h5>
                    <a href="reserva.php" class="btn btn-primary w-100">
                        Reservar
                    </a>
                </div>
            </div>
        </div>

    </div>

    <p id="semResultados" class="text-center text-muted mt-4 d-none">
        Nenhum hotel encontrado.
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
