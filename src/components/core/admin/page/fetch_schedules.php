<?php

require_once __DIR__ . '/../../../../database/conn.php';

// Fetch schedules where status is 'scheduled'
$sql = "SELECT event_name, event_started, event_ended FROM schedule WHERE status IN ('ongoing', 'scheduled')";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format the date in PHP before sending it to JavaScript
foreach ($schedules as &$schedule) {
    $schedule['start_time'] = date('M j g:i A', strtotime($schedule['event_started']));
    $schedule['end_time'] = date('M j g:i A', strtotime($schedule['event_ended']));
}

echo json_encode($schedules);
?>
