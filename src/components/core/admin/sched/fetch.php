<?php
try {
    $schedules = $pdo->connect()->prepare('SELECT * FROM schedule_list;');
    $schedules->execute();
    $sched_res = [];

    while ($row = $schedules->fetch(PDO::FETCH_ASSOC)) {
        $row['sdate'] = date('F d, Y h:i A', strtotime($row['start_datetime']));
        $row['edate'] = date('F d, Y h:i A', strtotime($row['end_datetime']));
        $sched_res[$row['id']] = $row;
    }
} catch (Exception $e) {
    throw new Exception('Fetch Schedule Failed (User)' . ' : ' . $e->getMessage());
} finally {
    $pdo = null;
}
?>

<script>
    // fetch data
    const scheds = JSON.parse('<?php echo json_encode($sched_res); ?>');
</script>