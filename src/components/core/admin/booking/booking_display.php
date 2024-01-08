<?php

try {
    date_default_timezone_set('Asia/Manila');
    $date_time = new DateTime();
    $date_now = $date_time->format('Y-m-d H:i:s');

    $get_query = "SELECT *
    FROM schedule 
    WHERE status IN ('ongoing', 'scheduled', 'ended');";
    
    $schedule = $pdo->prepare($get_query);
    // $schedule->bindParam(':date_now', $date_now, PDO::PARAM_STR);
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

        $row['datenow'] = $date_now;
        $row['pastcolor'] = '#64748b';

        // Set color based on role
        switch ($row['role']) {
            case 'outsider-renter':
                $row['color'] = '#3b82f6';
                break;
            case 'department-head':
                $row['color'] = '#22c55e';
                break;
            case 'school':
                $row['color'] = '#f43f5e';
                break;
            // Add more cases if needed

            default:
                $row['color'] = '#eab308'; // Set a default color if none of the cases match
        }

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