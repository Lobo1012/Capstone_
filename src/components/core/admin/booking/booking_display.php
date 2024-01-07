<?php

try {
    $get_query = "SELECT * FROM schedule WHERE status IN ('ongoing', 'scheduled', 'ended');";
    
    $bookings = $pdo->prepare($get_query);
    $bookings->execute();
    $sched_res = [];

    while ($row = $bookings->fetch(PDO::FETCH_ASSOC)) {
        $row['sdate'] = date('F d, Y h:i A', strtotime($row['event_started']));
        $row['edate'] = date('F d, Y h:i A', strtotime($row['event_ended']));
        $row['startdate'] = $row['event_started'];
        $row['enddate'] = $row['event_ended'];
        $sched_res[$row['schedule_id']] = $row;
    }
} catch (Exception $e) {
    throw new Exception('Fetch booking failed. Error: ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>

<script>
    // fetch schedule data
    const scheds = JSON.parse('<?php echo json_encode($sched_res); ?>');
</script>