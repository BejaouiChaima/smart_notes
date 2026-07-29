<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['notification_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing notification_id']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$stmt = $mysqli->prepare('UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('ii', $data['notification_id'], $_SESSION['user_id']);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Notification marked as read']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update: ' . $mysqli->error]);
}

$stmt->close();
$mysqli->close();
?>
