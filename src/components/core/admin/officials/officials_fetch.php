<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/officials.php';

$official_data = fetchOfficialsData($pdo);

$official_id = 1;

// Use the official ID to directly access officials data
$official = $official_data[$official_id] ?? null;