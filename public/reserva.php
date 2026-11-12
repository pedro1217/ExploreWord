
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva | ExploreWorld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            🌍 ExploreWorld
        </a>
        <a href="index.php" class="btn btn-outline-light">
            Voltar ao início
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm p-4">
                <h2 class="text-center mb-3">Solicitar reserva</h2>
                <p class="text-center text-muted">
                    Preencha as informações da sua viagem.
                </p>

                <form id="formReserva">
                    <div class="mb-3">
                        <label for="nomeReserva" class="form-label">
                            Nome completo
                        </label>
                        <input type="text" id="nomeReserva"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="emailReserva" class="form-label">
                            E-mail
                        </label>
                        <input type="email" id="emailReserva"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipoReserva" class="form-label">
                            Tipo de reserva
                        </label>
                        <select id="tipoReserva" class="form-select" required>
                            <option value="">Selecione</option>
                            <option value="hotel">Hotel</option>
                            <option value="pacote">Pacote turístico</option>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="dataEntrada" class="form-label">
                                Data de entrada
                            </label>
                            <input type="date" id="dataEntrada"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="dataSaida" class="form-label">
                                Data de saída
                            </label>
                            <input type="date" id="dataSaida"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quantidadePessoas" class="form-label">
                            Quantidade de pessoas
                        </label>
                        <input type="number" id="quantidadePessoas"
                               class="form-control" min="1" max="20"
                               value="1" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Verificar informações
                    </button>
                </form>

                <div id="mensagemReserva" class="mt-3"></div>
            </div>
        </div>
    </div>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
