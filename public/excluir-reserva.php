
<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/conexao.php';

// Aceita somente requisiÃ§Ãµes POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: minhas_reservas.php');
    exit;
}

// ProteÃ§Ã£o contra CSRF.
$tokenRecebido = $_POST['csrf_token'] ?? '';

if (
    !is_string($tokenRecebido) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $tokenRecebido)
) {
    http_response_code(403);
    exit('SolicitaÃ§Ã£o invÃ¡lida.');
}

// Valida o ID da reserva.
$reservaId = filter_var(
    $_POST['reserva_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$reservaId || $reservaId < 1) {
    $_SESSION['mensagem_reserva'] = 'Reserva invÃ¡lida.';
    header('Location: minhas_reservas.php');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];

try {
    $pdo->beginTransaction();

    // Bloqueia e verifica a reserva.
    $consulta = $pdo->prepare(
        'SELECT id, status
         FROM reservas
         WHERE id = :reserva_id
           AND usuario_id = :usuario_id
         FOR UPDATE'
    );

    $consulta->execute([
        'reserva_id' => $reservaId,
        'usuario_id' => $usuarioId
    ]);

    $reserva = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$reserva || $reserva['status'] !== 'cancelada') {
        throw new DomainException(
            'Somente reservas canceladas podem ser excluÃ­das.'
        );
    }

    // Exclui primeiro os itens relacionados.
    $consulta = $pdo->prepare(
        'DELETE FROM itens_reserva
         WHERE reserva_id = :reserva_id'
    );

    $consulta->execute([
        'reserva_id' => $reservaId
    ]);

    // Exclui a reserva principal.
    $consulta = $pdo->prepare(
        'DELETE FROM reservas
         WHERE id = :reserva_id
           AND usuario_id = :usuario_id
           AND status = :status'
    );

    $consulta->execute([
        'reserva_id' => $reservaId,
        'usuario_id' => $usuarioId,
        'status' => 'cancelada'
    ]);

    if ($consulta->rowCount() !== 1) {
        throw new RuntimeException(
            'NÃ£o foi possÃ­vel concluir a exclusÃ£o.'
        );
    }

    $pdo->commit();

    $_SESSION['mensagem_reserva'] =
        'Reserva excluÃ­da com sucesso!';

} catch (DomainException $erro) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['mensagem_reserva'] = $erro->getMessage();

} catch (Throwable $erro) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($erro->getMessage());

    $_SESSION['mensagem_reserva'] =
        'NÃ£o foi possÃ­vel excluir a reserva.';
}

header('Location: minhas_reservas.php');
exit;
?>

