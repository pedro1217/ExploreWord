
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
        h.descricao,
        h.imagem,
        d.nome AS destino,
        d.estado,
        q.id AS quarto_id,
        q.nome AS quarto_nome,
        q.capacidade,
        q.preco_diaria,
        q.quantidade
    FROM hoteis h
    INNER JOIN destinos d
        ON d.id = h.destino_id
    INNER JOIN quartos q
        ON q.hotel_id = h.id
    WHERE h.id = :id
    ORDER BY q.id ASC
    LIMIT 1
";
    
    } else {
        
$sql = "
    SELECT
        id,
        titulo,
        preco_pessoa
    FROM pacotes
    WHERE id = :id
";

    }

    $consulta = $pdo->prepare($sql);
    $consulta->execute(['id' => $id]);

    $opcaoSelecionada = $consulta->fetch(PDO::FETCH_ASSOC);



$imagemReserva = '';

if ($opcaoSelecionada) {

    $imagens = [
        1 => 'assets/img/hoteis/copacabana-palace.webp',
        2 => 'assets/img/hoteis/casa-da-montanha.jpg',
        3 => 'assets/img/hoteis/shalimar-praia.jpg',
        4 => 'assets/img/hoteis/hotel-maceio.jpg',
        5 => 'assets/img/hoteis/hotel-serra-estrela.jpg',
        6 => 'assets/img/hoteis/hotel-le-bristol.webp'
    ];

    $imagemReserva = $imagens[(int) $id] ?? '';
}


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
    <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<?php require __DIR__ . '/includes/navbar.php'; ?>

<main class="reserva-pagina">
    <div class="container py-5">

        
<div class="reserva-cabecalho-novo">
    <div class="reserva-breadcrumb">
        <a href="index.php">Início</a>
        <i class="bi bi-chevron-right"></i>

        <a href="<?= $tipo === 'hotel' ? 'hoteis.php' : 'pacotes.php' ?>">
            <?= $tipo === 'hotel' ? 'Hotéis' : 'Pacotes' ?>
        </a>

        <i class="bi bi-chevron-right"></i>
        <span>Reserva</span>
    </div>

    <h1>Confirme sua reserva</h1>
    <p>Revise os detalhes da sua viagem antes de finalizar.</p>
</div>


       
<div class="row g-4 align-items-start">
    <div class="col-lg-8">
        <div class="card reserva-card">


<?php if ($opcaoSelecionada): ?>

    <div class="reserva-hotel-info">

        <img
            src="<?= escapar($imagemReserva) ?>"
            alt="<?= escapar($opcaoSelecionada['titulo']) ?>"
            class="reserva-hotel-imagem"
        >

        <div class="reserva-hotel-detalhes">

            <span class="reserva-tipo-badge">
                <?= $tipo === 'hotel'
                    ? 'Hospedagem'
                    : 'Pacote turístico' ?>
            </span>

            <h3>
                <?= escapar($opcaoSelecionada['titulo']) ?>
            </h3>

            <?php if ($tipo === 'hotel'): ?>

                <p>
                    <i class="bi bi-geo-alt"></i>
                    <?= escapar($opcaoSelecionada['destino']) ?>
                    -
                    <?= escapar($opcaoSelecionada['estado']) ?>
                </p>

                <p>
                    <i class="bi bi-door-open"></i>
                    <?= escapar($opcaoSelecionada['quarto_nome']) ?>
                </p>

            <?php else: ?>

                <p>
                    <i class="bi bi-airplane"></i>
                    Experiência turística
                </p>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>

                    <h2>Informações da viagem</h2>
                    <p class="reserva-subtitulo">
                        Confira sua escolha e complete os campos abaixo.
                    </p>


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
    max="<?= $tipo === 'hotel'
        ? (int) ($opcaoSelecionada['capacidade'] ?? 1)
        : 20 ?>"
    value="1"
    required
>

<?php if ($tipo === 'hotel' && $opcaoSelecionada): ?>
    <small class="text-muted">
        <i class="bi bi-people"></i>
        Capacidade máxima:
        <?= (int) $opcaoSelecionada['capacidade'] ?>
        hóspedes por quarto.
    </small>
<?php endif; ?>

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

    <!-- COLUNA DIREITA -->
    <div class="col-lg-4">
        <div class="card resumo-reserva-card">

            <h3>
                <i class="bi bi-receipt"></i>
                Resumo da reserva
            </h3>

            <?php if ($opcaoSelecionada): ?>

                <h5>
                    <?= escapar($opcaoSelecionada['titulo']) ?>
                </h5>

                <p class="text-muted">
                    <?= $tipo === 'hotel'
                        ? 'Reserva de hospedagem'
                        : 'Pacote turístico' ?>
                </p>

                <hr>

                <?php if ($tipo === 'hotel'): ?>

                    <p>
                        <strong>Quarto:</strong>
                        <?= escapar($opcaoSelecionada['quarto_nome']) ?>
                    </p>

                    <p>
                        <strong>Capacidade:</strong>
                        <?= (int) $opcaoSelecionada['capacidade'] ?>
                        pessoas
                    </p>

                    <p>
                        <strong>Valor da diária:</strong>
                        R$ <?= number_format(
                            (float) $opcaoSelecionada['preco_diaria'],
                            2,
                            ',',
                            '.'
                        ) ?>
                    </p>

                <?php else: ?>

                    <p>
                        <strong>Preço por pessoa:</strong>
                        R$ <?= number_format(
                            (float) $opcaoSelecionada['preco_pessoa'],
                            2,
                            ',',
                            '.'
                        ) ?>
                    </p>

                <?php endif; ?>


<div
    id="resumoCalculo"
    data-tipo="<?= escapar($tipo) ?>"
    data-preco="<?= $tipo === 'hotel'
        ? (float) ($opcaoSelecionada['preco_diaria'] ?? 0)
        : (float) ($opcaoSelecionada['preco_pessoa'] ?? 0) ?>"
>
    <hr>

    <div class="resumo-linha">
        <span id="resumoDescricao">
            <?= $tipo === 'hotel'
                ? 'Selecione as datas'
                : '1 pessoa' ?>
        </span>

        <strong id="resumoSubtotal">—</strong>
    </div>

    <div class="resumo-total">
        <span>Valor total</span>
        <strong id="resumoValorTotal">—</strong>
    </div>
</div>

                <div class="resumo-aviso">
                    <i class="bi bi-info-circle"></i>
                    O valor total será calculado
                    conforme os dados informados.
                </div>

            <?php else: ?>

                <p class="text-muted">
                    Selecione um hotel ou pacote para continuar.
                </p>

            <?php endif; ?>

        </div>
    </div>

</div>
</div>
</main>


<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script src="assets/js/reserva-resumo.js"></script>
</body>
</html>
