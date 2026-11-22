
<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/conexao.php';

$usuarioId = (int) $_SESSION['usuario_id'];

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

// Busca somente as reservas do usuário logado.
$sql = "
    SELECT
        r.id,
        r.data_entrada,
        r.data_saida,
        r.quantidade_pessoas,
        r.valor_total,
        r.status,
        COALESCE(h.nome, p.titulo) AS titulo,
        CASE
            WHEN ir.quarto_id IS NOT NULL THEN 'Hotel'
            ELSE 'Pacote turístico'
        END AS tipo,
        q.nome AS quarto
    FROM reservas r
    INNER JOIN itens_reserva ir
        ON ir.reserva_id = r.id
    LEFT JOIN quartos q
        ON q.id = ir.quarto_id
    LEFT JOIN hoteis h
        ON h.id = q.hotel_id
    LEFT JOIN pacotes p
        ON p.id = ir.pacote_id
    WHERE r.usuario_id = :usuario_id
    ORDER BY r.id DESC
";

$consulta = $pdo->prepare($sql);
$consulta->execute([
    'usuario_id' => $usuarioId
]);

$reservas = $consulta->fetchAll(PDO::FETCH_ASSOC);

function formatarData($data)
{
    return date('d/m/Y', strtotime($data));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minhas Reservas | ExploreWorld</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>



<?php require __DIR__ . '/includes/navbar.php'; ?>


<main class="minhas-reservas-pagina">
    <div class="container py-5">

<?php if (isset($_SESSION['mensagem_reserva'])): ?>
    <div class="alert alert-info">
        <?= escapar($_SESSION['mensagem_reserva']) ?>
    </div>

    <?php unset($_SESSION['mensagem_reserva']); ?>
<?php endif; ?>


   
<div class="minhas-reservas-cabecalho">
    <span class="reservas-etiqueta">SUAS VIAGENS</span>

    <h1>Minhas <span>Reservas</span></h1>

    <p>
        Acompanhe suas viagens, confira os detalhes
        e gerencie suas reservas em um só lugar.
    </p>
</div>


    <?php if (empty($reservas)): ?>

        <div class="alert alert-info text-center">
            Você ainda não realizou nenhuma reserva.
        </div>

        <div class="text-center">
            <a href="index.php" class="btn btn-primary">
                Explorar destinos
            </a>
        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php foreach ($reservas as $reserva): ?>

                <div class="col-md-6">

                    <div class="card reserva-lista-card h-100">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-start mb-3">

                                <div>
                                    <small class="text-muted">
                                        Reserva #<?= (int) $reserva['id'] ?>
                                    </small>

                                    <h4 class="fw-bold mt-1">
                                        <?= escapar($reserva['titulo']) ?>
                                    </h4>

                                    <span class="text-muted">
                                        <?= escapar($reserva['tipo']) ?>
                                    </span>
                                </div>

                               
<?php
    $classeStatus = match ($reserva['status']) {
        'pendente' => 'status-pendente',
        'cancelada' => 'status-cancelada',
        'confirmada' => 'status-confirmada',
        default => 'status-padrao'
    };
?>

<span class="reserva-status <?= $classeStatus ?>">
    <?= escapar(ucfirst($reserva['status'])) ?>
</span>


                            </div>

<?php if ($reserva['status'] === 'pendente'): ?>
    <form
        action="cancelar-reserva.php"
        method="POST"
        class="mt-3"
        onsubmit="return confirm('Deseja realmente cancelar esta reserva?');"
    >
        <input
            type="hidden"
            name="reserva_id"
            value="<?= (int) $reserva['id'] ?>"
        >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= escapar($_SESSION['csrf_token']) ?>"
        >

        <button type="submit" class="btn btn-outline-danger btn-sm">
            Cancelar reserva
        </button>
    </form>
<?php endif; ?>

<?php if ($reserva['status'] === 'cancelada'): ?>

    <form
        action="excluir-reserva.php"
        method="POST"
        class="mt-3"
        onsubmit="return confirm('ATENÇÃO: esta reserva será excluída definitivamente. Deseja continuar?');"
    >

        <input
            type="hidden"
            name="reserva_id"
            value="<?= (int) $reserva['id'] ?>"
        >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= escapar($_SESSION['csrf_token']) ?>"
        >

        <button
            type="submit"
            class="btn btn-danger btn-sm"
        >
            Excluir reserva
        </button>

    </form>

<?php endif; ?>


                            <?php if ($reserva['quarto']): ?>
                                <p class="mb-2">
                                    <strong>Quarto:</strong>
                                    <?= escapar($reserva['quarto']) ?>
                                </p>
                            <?php endif; ?>

                            <hr>

                            <div class="row g-3">

                                <div class="col-6">
                                    <small class="text-muted">
                                        Entrada
                                    </small>
                                    <p class="fw-semibold mb-0">
                                        <?= formatarData($reserva['data_entrada']) ?>
                                    </p>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">
                                        Saída
                                    </small>
                                    <p class="fw-semibold mb-0">
                                        <?= formatarData($reserva['data_saida']) ?>
                                    </p>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">
                                        Pessoas
                                    </small>
                                    <p class="fw-semibold mb-0">
                                        <?= (int) $reserva['quantidade_pessoas'] ?>
                                    </p>
                                </div>

                                <div class="col-6">
                                    <small class="text-muted">
                                        Valor total
                                    </small>
                                    <p class="fw-bold text-success mb-0">
                                        R$ <?= number_format(
                                            (float) $reserva['valor_total'],
                                            2,
                                            ',',
                                            '.'
                                        ) ?>
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
