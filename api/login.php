<?php
header('Content-Type: application/json');
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to login.']);
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$stmt = $mysqli->prepare('SELECT id, password FROM users WHERE email = ? LIMIT 1');
if (! $stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->bind_result($id, $hash);

if ($stmt->fetch()) {
    if (password_verify($password, $hash)) {
        // Authentication successful
        $_SESSION['user_id'] = $id;
        $_SESSION['email'] = $email;
        echo json_encode(['success' => true, 'message' => 'Logged in successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
}

$stmt->close();
$mysqli->close();
