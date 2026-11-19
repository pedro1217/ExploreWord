
<?php
session_start();

require_once __DIR__ . '/../config/conexao.php';

function escapar($valor) {
    return htmlspecialchars(
        (string) ($valor ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$valorInformado = $_GET['valor'] ?? '';
$pessoasInformadas = $_GET['pessoas'] ?? '';

$valor = filter_var(
    $valorInformado,
    FILTER_VALIDATE_FLOAT
);

$pessoas = filter_var(
    $pessoasInformadas,
    FILTER_VALIDATE_INT
);

$erro = null;
$pacotes = [];

if (
    $valor === false ||
    !is_finite($valor) ||
    $valor <= 0 ||
    $pessoas === false ||
    $pessoas < 1 ||
    $pessoas > 20
) {
    $erro = "Informe um orçamento válido e de 1 a 20 pessoas.";
} else {
    $sql = "
        SELECT
            p.id,
            p.titulo,
            p.duracao_dias,
            p.preco_pessoa,
            d.nome AS destino,
            d.estado,
            (p.preco_pessoa * :pessoas) AS valor_total
        FROM pacotes p
        INNER JOIN destinos d
            ON p.destino_id = d.id
        WHERE (p.preco_pessoa * :pessoas_filtro) <= :valor
        ORDER BY valor_total ASC
    ";

    $consulta = $pdo->prepare($sql);

    $consulta->bindValue(
        ':pessoas',
        $pessoas,
        PDO::PARAM_INT
    );

    $consulta->bindValue(
        ':pessoas_filtro',
        $pessoas,
        PDO::PARAM_INT
    );

    $consulta->bindValue(
        ':valor',
        $valor,
        PDO::PARAM_STR
    );

    $consulta->execute();

    $pacotes = $consulta->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Viagens pelo orçamento | ExploreWorld</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=7">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light navbar-explore">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <span class="logo-explore">
                🌍 Explore<span>World</span>
            </span>
            <small class="logo-subtitle">
                VIAGENS QUE CONECTAM VOCÊ AO MUNDO
            </small>
        </a>

        <a href="index.php" class="btn btn-outline-primary">
            Voltar ao início
        </a>
    </div>
</nav>

<main class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold">
            Viagens que cabem no seu bolso
        </h1>

        <p class="text-muted">
            Encontre pacotes de acordo com seu orçamento.
        </p>
    </div>

    <?php if ($erro): ?>

        <div class="alert alert-danger">
            <?= escapar($erro) ?>
        </div>

    <?php else: ?>

        <div class="alert alert-info">
            Orçamento:
            <strong>
                R$ <?= number_format($valor, 2, ',', '.') ?>
            </strong>

            | Pessoas:
            <strong><?= $pessoas ?></strong>
        </div>

        <?php if (empty($pacotes)): ?>

            <div class="alert alert-warning">
                Nenhum pacote foi encontrado para esse orçamento.
                Tente outro valor ou quantidade de pessoas.
            </div>

        <?php else: ?>

            <div class="row g-4">

                <?php foreach ($pacotes as $pacote): ?>

                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm">

                            <div class="card-body">

                                <h3 class="card-title">
                                    <?= escapar($pacote['titulo']) ?>
                                </h3>

                                <p class="text-muted">
                                    📍 <?= escapar($pacote['destino']) ?>
                                    - <?= escapar($pacote['estado']) ?>
                                </p>

                                <p>
                                    📅 <?= (int) $pacote['duracao_dias'] ?>
                                    dias
                                </p>

                                <p class="mb-1">
                                    Preço por pessoa:
                                    <strong>
                                        R$ <?= number_format(
                                            (float) $pacote['preco_pessoa'],
                                            2, ',', '.'
                                        ) ?>
                                    </strong>
                                </p>

                                <h4 class="text-primary mt-3">
                                    Total: R$ <?= number_format(
                                        (float) $pacote['valor_total'],
                                        2, ',', '.'
                                    ) ?>
                                </h4>

                                <a
                                    href="reserva.php?tipo=pacote&id=<?= (int) $pacote['id'] ?>"
                                    class="btn btn-primary w-100 mt-3"
                                >
                                    Reservar pacote
                                </a>

                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    <?php endif; ?>

    <div class="text-center mt-5">
        <a href="index.php#planejar" class="btn btn-outline-primary">
            Fazer outra pesquisa
        </a>
    </div>

</main>

<footer class="bg-dark text-white text-center py-4">
    <p class="mb-0">
        &copy; 2026 ExploreWorld - Projeto de Desenvolvimento de Sistemas
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
