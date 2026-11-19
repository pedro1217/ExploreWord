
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

// Identifica o hotel ou pacote selecionado.
$tipo = $_GET['tipo'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$opcaoSelecionada = null;
$erroSelecao = null;
$erroReserva = null;
$sucessoReserva = null;

if (
    !in_array($tipo, ['hotel', 'pacote'], true) ||
    !$id ||
    $id < 1
) {
    $erroSelecao = 'Selecione um hotel ou pacote para continuar.';
} else {
    if ($tipo === 'hotel') {
        $sql = "
            SELECT
                h.id,
                h.nome AS titulo,
                q.id AS quarto_id,
                q.nome AS quarto_nome,
                q.capacidade,
                q.preco_diaria,
                q.quantidade
            FROM hoteis h
            INNER JOIN quartos q ON q.hotel_id = h.id
            WHERE h.id = :id
            ORDER BY q.id ASC
            LIMIT 1
        ";
    } else {
        $sql = "
            SELECT id, titulo
            FROM pacotes
            WHERE id = :id
        ";
    }

    $consulta = $pdo->prepare($sql);
    $consulta->execute(['id' => $id]);

    $opcaoSelecionada = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$opcaoSelecionada) {
        $erroSelecao = 'Hotel ou pacote não encontrado.';
    }
}

// Processa o formulário.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenRecebido = $_POST['csrf_token'] ?? '';

    if (
        !is_string($tokenRecebido) ||
        !hash_equals(
            $_SESSION['csrf_token'],
            $tokenRecebido
        )
    ) {
        $erroReserva = 'Solicitação inválida. Atualize a página e tente novamente.';

    } elseif ($erroSelecao) {
        $erroReserva = 'Selecione um hotel ou pacote válido.';

    } else {
        $entrada = $_POST['data_entrada'] ?? '';
        $saida = $_POST['data_saida'] ?? '';

        $pessoas = filter_var(
            $_POST['quantidade_pessoas'] ?? '',
            FILTER_VALIDATE_INT
        );

        $dataEntrada = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $entrada
        );

        $dataSaida = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $saida
        );

        $hoje = new DateTimeImmutable('today');

        $datasValidas =
            $dataEntrada !== false &&
            $dataSaida !== false &&
            $dataEntrada->format('Y-m-d') === $entrada &&
            $dataSaida->format('Y-m-d') === $saida;

        if (
            !$datasValidas ||
            $dataEntrada < $hoje ||
            $dataSaida <= $dataEntrada
        ) {
            $erroReserva = 'Verifique as datas da viagem.';

        } elseif (
            $pessoas === false ||
            $pessoas < 1 ||
            $pessoas > 20
        ) {
            $erroReserva = 'Informe entre 1 e 20 pessoas.';

        } else {
            try {
                $pdo->beginTransaction();

                $quartoId = null;
                $pacoteId = null;

                if ($tipo === 'hotel') {

                    // Busca e bloqueia o quarto durante a transação.
                    $consulta = $pdo->prepare(
                        'SELECT
                            id,
                            capacidade,
                            preco_diaria,
                            quantidade
                         FROM quartos
                         WHERE hotel_id = :hotel_id
                         ORDER BY id ASC
                         LIMIT 1
                         FOR UPDATE'
                    );

                    $consulta->execute([
                        'hotel_id' => $id
                    ]);

                    $quarto = $consulta->fetch(PDO::FETCH_ASSOC);

                    if (!$quarto) {
                        throw new DomainException(
                            'Nenhum quarto encontrado para este hotel.'
                        );
                    }

                    if ($pessoas > (int) $quarto['capacidade']) {
                        throw new DomainException(
                            'O quarto não comporta essa quantidade de pessoas.'
                        );
                    }

                    $quartoId = (int) $quarto['id'];

                    // Verifica reservas nas mesmas datas.
                    $consulta = $pdo->prepare(
                        "SELECT COALESCE(SUM(ir.quantidade), 0)
                         FROM itens_reserva ir
                         INNER JOIN reservas r
                            ON r.id = ir.reserva_id
                         WHERE ir.quarto_id = :quarto_id
                           AND r.status <> 'cancelada'
                           AND r.data_entrada < :saida
                           AND r.data_saida > :entrada"
                    );

                    $consulta->execute([
                        'quarto_id' => $quartoId,
                        'entrada' => $entrada,
                        'saida' => $saida
                    ]);

                    $reservados = (int) $consulta->fetchColumn();

                    $disponiveis =
                        (int) $quarto['quantidade'] - $reservados;

                    if ($disponiveis < 1) {
                        throw new DomainException(
                            'Não há quartos disponíveis nessas datas.'
                        );
                    }

                    $precoUnitario = (float) $quarto['preco_diaria'];

                    $diarias = (int) $dataEntrada
                        ->diff($dataSaida)->days;

                    $valorTotal = round(
                        $precoUnitario * $diarias,
                        2
                    );

                    $quantidadeItem = 1;

                } else {

                    // Busca o pacote e seu preço.
                    $consulta = $pdo->prepare(
                        'SELECT id, preco_pessoa
                         FROM pacotes
                         WHERE id = :id'
                    );

                    $consulta->execute(['id' => $id]);

                    $pacote = $consulta->fetch(PDO::FETCH_ASSOC);

                    if (!$pacote) {
                        throw new DomainException(
                            'Pacote turístico não encontrado.'
                        );
                    }

                    $pacoteId = (int) $pacote['id'];

                    $precoUnitario =
                        (float) $pacote['preco_pessoa'];

                    $valorTotal = round(
                        $precoUnitario * $pessoas,
                        2
                    );

                    $quantidadeItem = $pessoas;
                }

                // Salva a reserva.
                $consulta = $pdo->prepare(
                    "INSERT INTO reservas
                     (
                        usuario_id,
                        data_reserva,
                        data_entrada,
                        data_saida,
                        quantidade_pessoas,
                        valor_total,
                        status
                     )
                     VALUES
                     (
                        :usuario_id,
                        NOW(),
                        :entrada,
                        :saida,
                        :pessoas,
                        :valor_total,
                        'pendente'
                     )"
                );

                $consulta->execute([
                    'usuario_id' => $usuarioId,
                    'entrada' => $entrada,
                    'saida' => $saida,
                    'pessoas' => $pessoas,
                    'valor_total' => $valorTotal
                ]);

                $reservaId = (int) $pdo->lastInsertId();

                // Salva o quarto ou pacote escolhido.
                $consulta = $pdo->prepare(
                    'INSERT INTO itens_reserva
                     (
                        reserva_id,
                        quarto_id,
                        pacote_id,
                        quantidade,
                        preco_unitario
                     )
                     VALUES
                     (
                        :reserva_id,
                        :quarto_id,
                        :pacote_id,
                        :quantidade,
                        :preco
                     )'
                );

                $consulta->execute([
                    'reserva_id' => $reservaId,
                    'quarto_id' => $quartoId,
                    'pacote_id' => $pacoteId,
                    'quantidade' => $quantidadeItem,
                    'preco' => $precoUnitario
                ]);

                $pdo->commit();

                $sucessoReserva =
                    'Reserva cadastrada com sucesso! Número: ' .
                    $reservaId;

            } catch (DomainException $erro) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $erroReserva = $erro->getMessage();

            } catch (Throwable $erro) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log($erro->getMessage());

                $erroReserva =
                    'Não foi possível salvar a reserva. Tente novamente.';
            }
        }
    }
}
?>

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

                <?php if ($erroSelecao): ?>
                    <div class="alert alert-warning">
                        <?= escapar($erroSelecao) ?>
                        <a href="index.php" class="alert-link">
                            Escolher outra opção
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        Você selecionou:
                        <strong>
                            <?= escapar($opcaoSelecionada['titulo']) ?>
                        </strong>

                        <?php if ($tipo === 'hotel'): ?>
                            <div class="mt-3">
                                <p class="mb-1">
                                    <strong>Quarto:</strong>
                                    <?= escapar($opcaoSelecionada['quarto_nome']) ?>
                                </p>

                                <p class="mb-1">
                                    <strong>Capacidade:</strong>
                                    <?= (int) $opcaoSelecionada['capacidade'] ?>
                                    pessoas
                                </p>

                                <p class="mb-0">
                                    <strong>Valor da diária:</strong>
                                    R$ <?= number_format(
                                        (float) $opcaoSelecionada['preco_diaria'],
                                        2,
                                        ',',
                                        '.'
                                    ) ?>
                                </p>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

                <p class="text-center text-muted">
                    Preencha as informações da sua viagem.
                </p>

                <form id="formReserva" method="POST">

<input
    type="hidden"
    name="csrf_token"
    value="<?= escapar($_SESSION['csrf_token']) ?>"
>

                    <input type="hidden" name="tipo" value="<?= escapar($tipo) ?>">
                    <input type="hidden" name="item_id" value="<?= (int) $id ?>">

                    <div class="mb-3">
                        <label for="nomeReserva" class="form-label">
                            Nome completo
                        </label>
                        <input type="text" id="nomeReserva" name="nome"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="emailReserva" class="form-label">
                            E-mail
                        </label>
                        <input type="email" id="emailReserva" name="email"
                               class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipoReserva" class="form-label">
                            Tipo de reserva
                        </label>
                        <select id="tipoReserva" class="form-select" name="tiporeserva" required>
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
                            <input type="date" id="dataEntrada" name="data_entrada"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="dataSaida" class="form-label">
                                Data de saída
                            </label>
                            <input type="date" id="dataSaida" name="data_saida"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="quantidadePessoas" class="form-label">
                            Quantidade de pessoas
                        </label>

                        <input
                            type="number"
                            id="quantidadePessoas"
                            name="quantidade_pessoas"
                            class="form-control"
                            min="1"
                            max="20"
                            value="1"
                            required
                        >
                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100"
                        <?= $erroSelecao ? 'disabled' : '' ?>
                    >
                        Confirmar reserva
                    </button>

                </form>

                <div id="mensagemReserva" class="mt-3"></div>

                <?php if ($erroReserva): ?>
                    <div class="alert alert-danger mt-3">
                        <?= escapar($erroReserva) ?>
                    </div>
                <?php endif; ?>

                <?php if ($sucessoReserva): ?>
                    <div class="alert alert-success mt-3">
                        <?= escapar($sucessoReserva) ?>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</main>

<script src="assets/js/script.js"></script>
</body>
</html>
