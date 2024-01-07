<?php

try {
    $get_query = "SELECT *
    FROM schedule 
    WHERE status IN ('ongoing', 'scheduled', 'ended');";
    
    $schedule = $pdo->prepare($get_query);
    $schedule->execute();
    $sched_res = [];

    while ($row = $schedule->fetch(PDO::FETCH_ASSOC)) {
        $row['startdate'] = $row['start_date'] . ' ' . $row['start_time'];
        $row['enddate'] = $row['end_date'] . ' ' . $row['end_time'];

        $row['sdate'] = date('F d, Y ', strtotime($row['start_date']));
        $row['edate'] = date('F d, Y ', strtotime($row['end_date']));

        $row['stime'] = date('h:i A', strtotime($row['start_time']));
        $row['etime'] = date('h:i A', strtotime($row['end_time']));
        $row['time'] = $row['stime'] . ' - ' . $row['etime'];

        $sched_res[$row['schedule_id']] = $row;
    }
} catch (Exception $e) {
    throw new Exception('Fetch schedule failed. Error: ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>

<script>
    // fetch schedule data
    const scheds = JSON.parse('<?php echo json_encode($sched_res); ?>');
</script>