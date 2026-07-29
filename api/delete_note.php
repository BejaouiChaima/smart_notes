<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to delete a note.']);
    exit;
}

$note_id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($note_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid note id.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$stmt = $mysqli->prepare('DELETE FROM notes WHERE id = ? AND user_id = ? LIMIT 1');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('ii', $note_id, $_SESSION['user_id']);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Note deleted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'No note deleted (not found or unauthorized).']);
}

$stmt->close();
$mysqli->close();
