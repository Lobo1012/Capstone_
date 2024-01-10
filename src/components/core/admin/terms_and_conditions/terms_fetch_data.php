<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/terms.php';

$terms_data = fetchTermsAndConditionsData($pdo);

$id = 1;

// Use the admin ID from the session to directly access admin data
$terms = $terms_data[$id] ?? null;