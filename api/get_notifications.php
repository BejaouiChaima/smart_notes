<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

// First, generate any missing task reminders for this user
$query = "
    SELECT n.id, n.title, n.due_date
    FROM notes n
    WHERE n.user_id = ?
    AND n.type = 'task'
    AND n.is_done = 0
    AND n.due_date IS NOT NULL
    AND n.due_date >= NOW()
    AND n.due_date <= DATE_ADD(NOW(), INTERVAL 24 HOUR)
    AND NOT EXISTS (
        SELECT 1 FROM notifications 
        WHERE notifications.user_id = n.user_id 
        AND notifications.type = 'task_reminder'
        AND notifications.message LIKE CONCAT('%', n.title, '%')
    )
";

$stmt = $mysqli->prepare($query);
if ($stmt) {
    $stmt->bind_param('i', $_SESSION['user_id']);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $taskId = $row['id'];
            $title = $row['title'];
            $dueDate = $row['due_date'];
            
            $dueDateFormatted = date('F j, Y \a\t g:i A', strtotime($dueDate));
            $message = "Task \"$title\" is due on $dueDateFormatted";
            
            $insertStmt = $mysqli->prepare('INSERT INTO notifications (user_id, type, title, message, is_read, created_at) VALUES (?, ?, ?, ?, 0, NOW())');
            if ($insertStmt) {
                $notifType = 'task_reminder';
                $notifTitle = "Task Reminder: $title";
                $insertStmt->bind_param('isss', $_SESSION['user_id'], $notifType, $notifTitle, $message);
                $insertStmt->execute();
                $insertStmt->close();
            }
        }
    }
    $stmt->close();
}

// Get latest 5 notifications
$stmt = $mysqli->prepare('SELECT id, type, title, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
$unreadCount = 0;
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
    if ($row['is_read'] == 0) {
        $unreadCount++;
    }
}

echo json_encode([
    'success' => true,
    'notifications' => $notifications,
    'unread_count' => $unreadCount
]);

$stmt->close();
$mysqli->close();
?>
