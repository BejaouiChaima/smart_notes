<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to update a task.']);
    exit;
}

$note_id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($note_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid note id.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

// Only allow updating tasks that belong to the logged-in user
$stmt = $mysqli->prepare('UPDATE notes SET is_done = 1 WHERE id = ? AND user_id = ? AND type = "task" LIMIT 1');
if (! $stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('ii', $note_id, $_SESSION['user_id']);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Task marked as done.']);
} else {
    echo json_encode(['success' => false, 'message' => 'No task updated (not found or not a task).']);
}

$stmt->close();
$mysqli->close();
