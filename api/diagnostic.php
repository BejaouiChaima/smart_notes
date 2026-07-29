<?php
header('Content-Type: application/json');
session_start();

// Simple diagnostic endpoint to test the app
$response = [
    'session_user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
    'authenticated' => isset($_SESSION['user_id']),
    'request_method' => $_SERVER['REQUEST_METHOD'],
    'server_time' => date('Y-m-d H:i:s'),
    'php_version' => phpversion(),
    'mysqli_enabled' => extension_loaded('mysqli'),
];

// Try to connect to database
$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$dbName = 'smart_notes';

$mysqli = new mysqli($host, $user, $pass, $dbName, $port);
if ($mysqli->connect_errno) {
    $response['database_status'] = 'error';
    $response['database_error'] = $mysqli->connect_error;
} else {
    $response['database_status'] = 'connected';
    
    // Check tables
    $tables = [];
    $result = $mysqli->query("SHOW TABLES");
    while ($row = $result->fetch_row()) {
        $tables[] = $row[0];
    }
    $response['tables'] = $tables;
    
    // Check notes table structure
    if (in_array('notes', $tables)) {
        $columns = [];
        $result = $mysqli->query("DESCRIBE notes");
        while ($row = $result->fetch_assoc()) {
            $columns[] = $row['Field'];
        }
        $response['notes_columns'] = $columns;
    }
    
    $mysqli->close();
}

echo json_encode($response, JSON_PRETTY_PRINT);
?>
