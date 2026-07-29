<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to update a note.']);
    exit;
}

$note_id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($note_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid note id.']);
    exit;
}

$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$content = isset($_POST['content']) ? trim($_POST['content']) : '';
$type = isset($_POST['type']) ? trim($_POST['type']) : 'note';
$due_date = isset($_POST['due_date']) ? trim($_POST['due_date']) : null;

if ($title === '' || $content === '') {
    echo json_encode(['success' => false, 'message' => 'Title and content are required.']);
    exit;
}

if (!in_array($type, ['note', 'task'], true)) {
    echo json_encode(['success' => false, 'message' => 'Invalid type.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

// Update the note (only if it belongs to the logged-in user)
if ($due_date === null || $due_date === '') {
    $stmt = $mysqli->prepare('UPDATE notes SET title = ?, content = ?, type = ?, due_date = NULL WHERE id = ? AND user_id = ? LIMIT 1');
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
        exit;
    }
    $stmt->bind_param('sssii', $title, $content, $type, $note_id, $_SESSION['user_id']);
} else {
    $stmt = $mysqli->prepare('UPDATE notes SET title = ?, content = ?, type = ?, due_date = ? WHERE id = ? AND user_id = ? LIMIT 1');
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
        exit;
    }
    $stmt->bind_param('ssssii', $title, $content, $type, $due_date, $note_id, $_SESSION['user_id']);
}

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true, 'message' => 'Note updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No note updated (not found or unauthorized).']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $stmt->error]);
}

$stmt->close();
$mysqli->close();
