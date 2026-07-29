<?php
header('Content-Type: application/json');

// Set error handler to catch fatal errors and output JSON
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    header('Content-Type: application/json', true);
    echo json_encode([
        'success' => false,
        'message' => 'PHP Error: ' . $errstr . ' in ' . $errfile . ':' . $errline
    ]);
    exit;
});

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit;
}

$mysqli = require __DIR__ . '/../config/database.php';

$stmt = $mysqli->prepare('SELECT id, title, content, type, due_date, is_done, reminder_shown, created_at FROM notes WHERE user_id = ? ORDER BY created_at DESC');
if (! $stmt) {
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
if (!$result) {
    echo json_encode(['success' => false, 'message' => 'Get result failed: ' . $stmt->error]);
    $stmt->close();
    $mysqli->close();
    exit;
}

$notes = [];
while ($row = $result->fetch_assoc()) {
    // Compute status based on task state and due date
    if ($row['is_done'] == 1) {
        $row['status'] = 'done';
    } elseif ($row['due_date']) {
        $dueDateTime = strtotime($row['due_date']);
        $now = time();
        $today = strtotime('today');
        $dueDate = strtotime('today', $dueDateTime);
        
        if ($dueDateTime < $now) {
            $row['status'] = 'overdue';
        } elseif ($dueDate == $today) {
            $row['status'] = 'today';
        } else {
            $row['status'] = 'upcoming';
        }
    } else {
        $row['status'] = 'upcoming';
    }
    
    // Check if task needs a reminder (within next 24 hours, not done, reminder not shown)
    $row['show_reminder'] = false;
    if ($row['type'] === 'task' && $row['is_done'] == 0 && $row['reminder_shown'] == 0 && $row['due_date']) {
        $dueTime = strtotime($row['due_date']);
        $now = time();
        $inTwentyFourHours = $now + (24 * 3600);
        
        if ($dueTime >= $now && $dueTime <= $inTwentyFourHours) {
            $row['show_reminder'] = true;
        }
    }
    
    $notes[] = $row;
}

// Sort by priority: overdue > today > upcoming > done
// Secondary sort by due_date ascending
usort($notes, function($a, $b) {
    $priorityMap = ['overdue' => 0, 'today' => 1, 'upcoming' => 2, 'done' => 3];
    $aPriority = $priorityMap[$a['status']] ?? 4;
    $bPriority = $priorityMap[$b['status']] ?? 4;
    
    if ($aPriority !== $bPriority) {
        return $aPriority <=> $bPriority;
    }
    
    // If same priority, sort by due_date ascending
    $aDueDate = $a['due_date'] ? strtotime($a['due_date']) : PHP_INT_MAX;
    $bDueDate = $b['due_date'] ? strtotime($b['due_date']) : PHP_INT_MAX;
    
    return $aDueDate <=> $bDueDate;
});

echo json_encode(['success' => true, 'notes' => $notes]);

$stmt->close();
$mysqli->close();
