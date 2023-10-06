<?php
session_start();
require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/../classes/VenueCrud.php';

use Conn\Database;
use Schedule\VenueCrud;

$pdo = new Database();
$venue = new VenueCrud('');