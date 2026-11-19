
<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$sql = "
    SELECT
        h.id,
        h.nome,
        h.descricao,
        h.imagem,
        d.nome AS destino,
        d.estado,
        MIN(q.preco_diaria) AS preco_diaria
    FROM hoteis h
    INNER JOIN destinos d ON h.destino_id = d.id
    LEFT JOIN quartos q ON q.hotel_id = h.id
    GROUP BY
        h.id, h.nome, h.descricao, h.imagem,
        d.nome, d.estado
    ORDER BY h.id ASC
";

$consulta = $pdo->query($sql);
$hoteis = $consulta->fetchAll();

function escapar($valor) {
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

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
                
<?php if (isset($_SESSION['usuario_id'])): ?>

    <li class="nav-item">
        <span class="nav-link">
            Olá, <?= escapar($_SESSION['usuario_nome']) ?>!
        </span>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            Sair
        </a>
    </li>

<?php else: ?>

    <li class="nav-item">
        <a class="nav-link" href="login.php">
            Entrar
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="cadastro.php">
            Cadastre-se
        </a>
    </li>

<?php endif; ?>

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

    <?php foreach ($hoteis as $hotel): ?>

        <div class="col-md-4 hotel-card">
            <div class="card h-100 shadow-sm">

                <?php
                    $imagemPadrao = 'assets/img/hoteis/hotel-padrao.jpg';
                    $imagem = trim((string) ($hotel['imagem'] ?? ''));

                    if ($imagem === '') {
                        $imagem = $imagemPadrao;
                    } elseif (!preg_match('~^https?://~i', $imagem)) {
                        // Nomes de arquivo no banco apontam para a pasta de fotos dos hotéis.
                        $caminho = str_replace('\\', '/', $imagem);
                        $caminho = ltrim($caminho, '/');
                        if (strpos($caminho, '/') === false) {
                            $caminho = 'assets/img/hoteis/' . $caminho;
                        }
                        $imagem = is_file(__DIR__ . '/' . $caminho)
                            ? $caminho
                            : $imagemPadrao;
                    }
                ?>

                <img
                    src="<?= escapar($imagem) ?>"
                    onerror="this.onerror=null; this.src='assets/img/hoteis/hotel-padrao.jpg';"
                    class="card-img-top"
                    alt="<?= escapar($hotel['nome']) ?>"
                >

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">
                        <?= escapar($hotel['nome']) ?>
                    </h5>

                    <p class="text-muted">
                        <?= escapar($hotel['destino']) ?>
                        -
                        <?= escapar($hotel['estado']) ?>
                    </p>

                    <p>
                        <?= escapar($hotel['descricao']) ?>
                    </p>

                    <h5 class="text-primary">
                        <?php if ($hotel['preco_diaria'] !== null): ?>
                            R$
                            <?= number_format(
                                (float) $hotel['preco_diaria'],
                                2, ',', '.'
                            ) ?>
                            / noite
                        <?php else: ?>
                            Preço indisponível
                        <?php endif; ?>
                    </h5>

                    <a
                        href="reserva.php?tipo=hotel&id=<?= (int) $hotel['id'] ?>"
                        class="btn btn-primary w-100 mt-auto"
                    >
                        Reservar
                    </a>

                </div>
            </div>
        </div>

    <?php endforeach; ?>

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
