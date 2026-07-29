<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['notification_id']) || !isset($data['is_read'])) {
    echo json_encode(['success' => false, 'message' => 'Missing notification_id or is_read']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

// Toggle the is_read status
$newStatus = $data['is_read'] ? 0 : 1;

$stmt = $mysqli->prepare('UPDATE notifications SET is_read = ? WHERE id = ? AND user_id = ?');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('iii', $newStatus, $data['notification_id'], $_SESSION['user_id']);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Notification status updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update: ' . $mysqli->error]);
}

$stmt->close();
$mysqli->close();
?>
