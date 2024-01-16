<?php

require_once __DIR__ . '/../../../../database/conn.php';
require_once __DIR__ . '/terms.php';

$terms_data = getAllTerms($pdo);