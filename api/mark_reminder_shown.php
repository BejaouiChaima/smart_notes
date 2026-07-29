<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['note_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing note_id']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$stmt = $mysqli->prepare('UPDATE notes SET reminder_shown = 1 WHERE id = ? AND user_id = ?');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('ii', $data['note_id'], $_SESSION['user_id']);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Reminder marked as shown']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update: ' . $mysqli->error]);
}

$stmt->close();
$mysqli->close();
?>
