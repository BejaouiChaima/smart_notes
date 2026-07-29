<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to create a note.']);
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

// If due_date is empty, insert without it so it stays NULL
if ($due_date === null || $due_date === '') {
    $stmt = $mysqli->prepare('INSERT INTO notes (user_id, title, content, type) VALUES (?, ?, ?, ?)');
    if (! $stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
        exit;
    }
    $stmt->bind_param('isss', $_SESSION['user_id'], $title, $content, $type);
} else {
    // Expecting a datetime string like '2026-01-29 12:34:00'
    $stmt = $mysqli->prepare('INSERT INTO notes (user_id, title, content, type, due_date) VALUES (?, ?, ?, ?, ?)');
    if (! $stmt) {
        echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
        exit;
    }
    $stmt->bind_param('issss', $_SESSION['user_id'], $title, $content, $type, $due_date);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Note created.', 'note_id' => $stmt->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Insert failed: ' . $mysqli->error]);
}

$stmt->close();
$mysqli->close();
