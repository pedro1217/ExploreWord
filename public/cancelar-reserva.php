
<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: minhas_reservas.php');
    exit;
}

// Verifica o token de seguranÃ§a do formulÃ¡rio.
$tokenRecebido = $_POST['csrf_token'] ?? '';

if (
    !is_string($tokenRecebido) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $tokenRecebido)
) {
    http_response_code(403);
    exit('SolicitaÃ§Ã£o invÃ¡lida.');
}

$reservaId = filter_var(
    $_POST['reserva_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$reservaId || $reservaId < 1) {
    header('Location: minhas_reservas.php');
    exit;
}

$usuarioId = (int) $_SESSION['usuario_id'];

try {
    $consulta = $pdo->prepare(
        "UPDATE reservas
         SET status = 'cancelada'
         WHERE id = :reserva_id
           AND usuario_id = :usuario_id
           AND status = 'pendente'"
    );

    $consulta->execute([
        'reserva_id' => $reservaId,
        'usuario_id' => $usuarioId
    ]);

    $_SESSION['mensagem_reserva'] =
        $consulta->rowCount() > 0
        ? 'Reserva cancelada com sucesso!'
        : 'NÃ£o foi possÃ­vel cancelar essa reserva.';

} catch (PDOException $erro) {
    error_log($erro->getMessage());

    $_SESSION['mensagem_reserva'] =
        'Ocorreu um erro ao cancelar a reserva.';
}

header('Location: minhas_reservas.php');
exit;
?>

