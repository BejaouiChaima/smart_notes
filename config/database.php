<?php
// Simple MySQLi connection for the smart_notes app
// Host: localhost (127.0.0.1), User: root, Password: empty, Port: 3306

$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$dbName = 'smart_notes';

// Create the MySQLi connection
$mysqli = new mysqli($host, $user, $pass, $dbName, $port);

// Check for a connection error and return JSON for API calls
if ($mysqli->connect_errno) {
    // Detect if this is an API call
    if (strpos($_SERVER['REQUEST_URI'], '/api/') !== false || strpos($_SERVER['REQUEST_URI'], 'api%2F') !== false) {
        header('Content-Type: application/json', true);
        echo json_encode([
            'success' => false, 
            'message' => 'Database connection failed: ' . $mysqli->connect_error
        ]);
    } else {
        echo 'Database connection failed: ' . $mysqli->connect_error;
    }
    exit;
}

// Return the MySQLi instance so callers can do: $db = require 'config/database.php';
return $mysqli;
