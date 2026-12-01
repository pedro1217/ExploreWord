
<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';

$destinoBusca = trim($_GET['destino'] ?? '');

$sql = "
    SELECT
        p.id,
        p.titulo,
        p.descricao,
        p.duracao_dias,
        p.preco_pessoa,
        p.imagem,
        d.nome AS destino,
        d.estado
    FROM pacotes p
    INNER JOIN destinos d ON p.destino_id = d.id
    WHERE 1 = 1
";

$parametros = [];

if ($destinoBusca !== '') {
    $sql .= "
        AND (
            d.nome LIKE :destino
            OR p.titulo LIKE :titulo
            OR d.estado LIKE :estado
        )
    ";

    $parametros['destino'] = '%' . $destinoBusca . '%';
    $parametros['titulo'] = '%' . $destinoBusca . '%';
    $parametros['estado'] = '%' . $destinoBusca . '%';
}

$sql .= " ORDER BY p.id ASC";

$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);
$pacotes = $consulta->fetchAll();

function escapar($valor)
{
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$imagensPacotes = [
    1 => 'https://th.bing.com/th/id/R.58c7cd07743a65337c18c919bcaa1fc5?rik=TJqBfegI01c7Gw&riu=http%3a%2f%2fwww.getsready.com%2fwp-content%2fuploads%2f2016%2f08%2fRio-de-Janeiro-an-amazing-part-in-brazil.jpg&ehk=Dx7YdRlKPvbF%2fRsGg%2fGXOhSNQyYcyiqFKpqr7IoS3s8%3d&risl=&pid=ImgRaw&r=0',

    2 => 'https://d18m3re1tsq8hv.cloudfront.net/wp-content/uploads/2019/07/gramado-02.jpg',

    3 => 'https://todosdestinos.com/wp-content/uploads/2018/12/porto-seguro.jpg',

    4 => 'https://th.bing.com/th/id/R.6100de16c97e69cb3e07ceeea98a33d5?rik=umEU3xW7sCaR5g&pid=ImgRaw&r=0',

    5 => 'https://uploads.grupodicas.com/2024/03/campos-do-jordao-panoramica-640x400.jpg',

    6 => 'https://images.squarespace-cdn.com/content/v1/55f0284be4b031210ec90d65/1468628873300-Y6SGW4XF58VQ5840IOXY/AdobeStock_76769464+-+Paris+Skyline.jpeg'
];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Pacotes Turísticos | ExploreWorld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<?php require __DIR__ . '/includes/navbar.php'; ?>

<section class="pacotes-pagina">

    <div class="container py-5">

        <div class="pacotes-cabecalho">
            <h1>
                Explore nossos
                <span>pacotes turísticos</span>
            </h1>

            <p>
                Encontre experiências incríveis
                para sua próxima viagem.
            </p>
        </div>

        <div class="pacotes-busca">
            <input
                type="text"
                id="buscarPacote"
                class="form-control form-control-lg"
                placeholder="🔍 Pesquisar pacote ou destino..."
                aria-label="Pesquisar pacote ou destino"
            >
        </div>

        <?php if ($destinoBusca !== ''): ?>

            <div class="d-flex justify-content-between
                        align-items-center mb-4 mt-4">

                <p class="mb-0">
                    Resultados para:
                    <strong>
                        <?= escapar($destinoBusca) ?>
                    </strong>
                </p>

                <a href="pacotes.php"
                   class="btn btn-outline-primary btn-sm">
                    Limpar pesquisa
                </a>

            </div>

        <?php endif; ?>

        <div class="row g-4" id="listaPacotes">

            <?php foreach ($pacotes as $pacote): ?>

                <?php
                $imagem = $imagensPacotes[(int) $pacote['id']]
                    ?? ($pacote['imagem'] ?: 
                    'https://placehold.co/800x500?text=ExploreWorld');
                ?>

                <div class="col-md-4 pacote-card">

                    <div class="card h-100 shadow-sm">

                        <img
                            src="<?= escapar($imagem) ?>"
                            class="card-img-top"
                            alt="<?= escapar($pacote['titulo']) ?>"
                            loading="lazy"
                            onerror="this.onerror=null;this.src='https://placehold.co/800x500?text=ExploreWorld';"
                        >

                        <div class="card-body d-flex flex-column">

                            <h5 class="card-title">
                                <?= escapar($pacote['titulo']) ?>
                            </h5>

                            <p class="text-muted">
                                <?= escapar($pacote['destino']) ?>
                                -
                                <?= escapar($pacote['estado']) ?>
                            </p>

                            <p>
                                <i class="bi bi-calendar-event"></i>

                                <?= (int) $pacote['duracao_dias'] ?>
                                dias de viagem
                            </p>

                            <p>
                                <?= escapar($pacote['descricao']) ?>
                            </p>

                            <h5 class="text-primary">
                                R$ <?= number_format(
                                    (float) $pacote['preco_pessoa'],
                                    2,
                                    ',',
                                    '.'
                                ) ?>
                                / pessoa
                            </h5>

                            <a
                                href="reserva.php?tipo=pacote&id=<?= (int) $pacote['id'] ?>"
                                class="btn btn-primary w-100 mt-auto"
                            >
                                Ver pacote
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

        <p id="semPacotes"
           class="text-center text-muted mt-4 <?= empty($pacotes) ? '' : 'd-none' ?>">

            Nenhum pacote encontrado.

        </p>

    </div>

</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>

</body>
</html>
