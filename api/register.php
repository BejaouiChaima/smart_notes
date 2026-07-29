<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Use POST to register.']);
    exit;
}

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $mysqli->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
if (! $stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('ss', $email, $hash);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User registered successfully.']);
} else {
    // Duplicate email will raise error 1062
    if ($mysqli->errno === 1062) {
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed: ' . $mysqli->error]);
    }
}

$stmt->close();
$mysqli->close();
