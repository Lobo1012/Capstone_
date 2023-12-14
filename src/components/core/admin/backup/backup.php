<?php 
 
    // include first the function in your other file
    include "backup_function.php";
 
    //Database Credentials Vairables
    $servername = "localhost";
    $username = "root";
    $password = "";
    $db_name = "evsu_venue_reservation";
 
    // Initiating the backup database function
    backDb($servername, $username, $password, $db_name);
?>