<?php

require __DIR__ . '/config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Metodo invalido']);
    exit;
}

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Sessao invalida']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'JSON invalido']);
    exit;
}

$sessionClientId = $data['sessionId'] ?? null;
$roomId          = $data['sala'] ?? null;
$durationMs      = (int)($data['duracionMs'] ?? $data['durationMs'] ?? 0);

$allowedRooms = ['principal', 'triasico', 'jurasico', 'cretacico'];

if (!is_string($sessionClientId) || strlen($sessionClientId) > 64) {
    $sessionClientId = null;
}

if (!is_string($roomId) || !in_array($roomId, $allowedRooms, true) || $durationMs <= 0 || $durationMs > 86400000) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Dados invalidos']);
    exit;
}

$userId = (int)$_SESSION['user_id'];

try {
    $stmt = $pdo->prepare(
        "INSERT INTO visit_logs (user_id, session_client_id, room_id, duration_ms)
         VALUES (:user_id, :session_client_id, :room_id, :duration_ms)"
    );
    $stmt->execute([
        ':user_id'           => $userId,
        ':session_client_id' => $sessionClientId,
        ':room_id'           => $roomId,
        ':duration_ms'       => $durationMs,
    ]);

    echo json_encode(['ok' => true]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Erro ao gravar log']);
}
