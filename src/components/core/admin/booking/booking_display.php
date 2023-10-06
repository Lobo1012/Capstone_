<?php

try {
    $booking = $pdo->prepare('SELECT * FROM booking;');
    $booking->execute();
    $sched_res = [];

    while ($row = $booking->fetch(PDO::FETCH_ASSOC)) {
        $row['sdate'] = date('F d, Y h:i A', strtotime($row['event_started']));
        $row['edate'] = date('F d, Y h:i A', strtotime($row['event_ended']));
        $sched_res[$row['id']] = $row;
    }
} catch (Exception $e) {
    throw new Exception('Fetch Booking Failed. Error: ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>

<script>
    // fetch schedule data
    const scheds = JSON.parse('<?php echo json_encode($sched_res); ?>');
</script>


