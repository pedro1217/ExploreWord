
<?php
session_start();
require_once __DIR__ . '/../config/conexao.php';

$destinoBusca = trim($_GET['destino'] ?? '');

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
    WHERE 1 = 1
";

$parametros = [];

if ($destinoBusca !== '') {
    $sql .= "
        AND (
            d.nome LIKE :destino
            OR h.nome LIKE :hotel
            OR d.estado LIKE :estado
        )
    ";

    $parametros['destino'] = '%' . $destinoBusca . '%';
    $parametros['hotel'] = '%' . $destinoBusca . '%';
    $parametros['estado'] = '%' . $destinoBusca . '%';
}

$sql .= "
    GROUP BY
        h.id, h.nome, h.descricao, h.imagem,
        d.nome, d.estado
    ORDER BY h.id ASC
";

$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);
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
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>


<?php require __DIR__ . '/includes/navbar.php'; ?>


<section class="hoteis-pagina">
    <div class="container py-5">
    
<div class="hoteis-cabecalho">
    <h1>Encontre seu <span>hotel ideal</span></h1>
    <p>Explore nossas opções de hospedagem e encontre o lugar perfeito para sua viagem.</p>
</div>

<div class="hoteis-busca">
    <input
        type="text"
        id="buscarHotel"
        class="form-control form-control-lg"
        placeholder="🔍 Pesquisar hotel ou destino..."
        aria-label="Pesquisar hotel ou destino"
    >
</div>


<?php if ($destinoBusca !== ''): ?>

    <div class="d-flex justify-content-between
                align-items-center mb-4 mt-4">

        <p class="mb-0">
            Resultados para:
            <strong><?= escapar($destinoBusca) ?></strong>
        </p>

        <a href="hoteis.php"
           class="btn btn-outline-primary btn-sm">
            Limpar pesquisa
        </a>

    </div>

<?php endif; ?>


   
<!-- Lista de hotéis -->
<div class="row g-4" id="listaHoteis">

    <?php foreach ($hoteis as $hotel): ?>

        <div class="col-md-4 hotel-card">
            <div class="card h-100 shadow-sm">

                <?php
                   




$imagensHoteis = [
    1 => 'assets/img/hoteis/copacabana-palace.webp',
    2 => 'assets/img/hoteis/casa-da-montanha.jpg',
    3 => 'assets/img/hoteis/shalimar-praia.jpg',
    4 => 'assets/img/hoteis/hotel-maceio.jpg',
    5 => 'assets/img/hoteis/hotel-serra-estrela.jpg',
    6 => 'assets/img/hoteis/hotel-le-bristol.webp'
];

$imagem = $imagensHoteis[(int) $hotel['id']]
    ?? 'assets/img/hoteis/hotel-padrao.jpg';



                ?>

                <img
                    src="<?= escapar($imagem) ?>"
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

    <p id="semResultados"
   class="text-center text-muted mt-4 <?= empty($hoteis) ? '' : 'd-none' ?>">
    Nenhum hotel encontrado.
</p>
        </div>
</section>


<?php require __DIR__ . '/includes/footer.php'; ?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
