<?php
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

// Find tasks due within 24 hours that don't have a notification yet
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
        AND notifications.message LIKE CONCAT('%Task ID: ', n.id, '%')
    )
";

$stmt = $mysqli->prepare($query);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $mysqli->error]);
    exit;
}

$stmt->bind_param('i', $_SESSION['user_id']);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Execute failed: ' . $stmt->error]);
    $stmt->close();
    $mysqli->close();
    exit;
}

$result = $stmt->get_result();
$createdCount = 0;

// Create notifications for each task
while ($row = $result->fetch_assoc()) {
    $taskId = $row['id'];
    $title = $row['title'];
    $dueDate = $row['due_date'];
    
    // Format the notification message
    $dueDateFormatted = date('F j, Y \a\t g:i A', strtotime($dueDate));
    $message = "Task \"$title\" is due on $dueDateFormatted";
    
    // Insert notification
    $insertStmt = $mysqli->prepare('
        INSERT INTO notifications (user_id, type, title, message, is_read, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ');
    
    if ($insertStmt) {
        $notifType = 'task_reminder';
        $notifTitle = "Task Reminder: $title";
        $isRead = 0;
        
        $insertStmt->bind_param('isssi', $_SESSION['user_id'], $notifType, $notifTitle, $message, $isRead);
        if ($insertStmt->execute()) {
            $createdCount++;
        }
        $insertStmt->close();
    }
}

$stmt->close();
$mysqli->close();

echo json_encode([
    'success' => true,
    'message' => "Created $createdCount task reminder notifications",
    'created' => $createdCount
]);
?>
