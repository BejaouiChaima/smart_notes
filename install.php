<?php
// Simple installer for smart_notes
// Connects to MySQL, creates the database and required tables.

$host = '127.0.0.1';
$port = 3306;
$user = 'root';
$pass = '';
$dbName = 'smart_notes';

// Connect to MySQL server (no database selected yet)
$mysqli = new mysqli($host, $user, $pass, '', $port);
if ($mysqli->connect_errno) {
    echo "Connection failed: " . $mysqli->connect_error;
    exit;
}

// Create database if it does not exist
$createDbSql = "CREATE DATABASE IF NOT EXISTS `" . $mysqli->real_escape_string($dbName) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (! $mysqli->query($createDbSql)) {
    echo "Database creation failed: " . $mysqli->error;
    $mysqli->close();
    exit;
}

// Select the newly created (or existing) database
if (! $mysqli->select_db($dbName)) {
    echo "Failed to select database: " . $mysqli->error;
    $mysqli->close();
    exit;
}

// Create `users` table
$usersSql = "CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (! $mysqli->query($usersSql)) {
    echo "Error creating users table: " . $mysqli->error;
    $mysqli->close();
    exit;
}

// Create `notes` table
$notesSql = "CREATE TABLE IF NOT EXISTS `notes` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `type` ENUM('note','task') NOT NULL,
  `due_date` DATETIME NULL,
  `is_done` TINYINT DEFAULT 0,
  `reminder_shown` TINYINT DEFAULT 0, /* Tracks if 24-hour before-due notification has been displayed */
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (! $mysqli->query($notesSql)) {
    echo "Error creating notes table: " . $mysqli->error;
    $mysqli->close();
    exit;
}

// Create `notifications` table
$notificationsSql = "CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `type` VARCHAR(50) NOT NULL, /* 'reminder', 'task_completed', 'task_overdue', etc. */
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` TINYINT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
if (! $mysqli->query($notificationsSql)) {
    echo "Error creating notifications table: " . $mysqli->error;
    $mysqli->close();
    exit;
}

echo "Database and tables created successfully.";

$mysqli->close();

?>
