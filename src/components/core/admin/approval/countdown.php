<?php

require_once __DIR__ . '/../../functions/session.php';
require_once __DIR__ . '/../../../../database/conn.php';

// Get the customer's ID from the session.
$customerId = $_SESSION['customer_id'];

// Get the customer's countdown from the database.
$sql = 'SELECT countdown FROM customer WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':id', $customerId);
$stmt->execute();
$countdown = $stmt->fetchColumn();

// Calculate the remaining time in the countdown.
$remainingTime = $countdown - time();

// Convert the remaining time to a human-readable format.
$days = (int) floor($remainingTime / (24 * 3600));
$hours = (int) floor(($remainingTime % (24 * 3600)) / 3600);
$minutes = (int) floor(($remainingTime % 3600) / 60);

// Display the countdown timer.
echo <<<HTML
  <div class="countdown">
    <h2>Your session will expire in:</h2>
    <div class="time">
      <span id="days">$days</span> days
      <span id="hours">$hours</span> hours
      <span id="minutes">$minutes</span> minutes
    </div>
  </div>
HTML;

// Close the database connection.
$pdo = null;





function customerLogin($pdo, $email, $password) {
  // Get the customer's ID from the database.
  $sql = 'SELECT id FROM customer WHERE email = :email AND password = :password';
  $stmt = $pdo->prepare($sql);
  $stmt->bindParam(':email', $email);
  $stmt->bindParam(':password', $password);
  $stmt->execute();
  $customerId = $stmt->fetchColumn();

  // Update the customer's countdown column.
  $sql = 'UPDATE customer SET countdown = NOW() + INTERVAL 48 HOUR WHERE id = :id';
  $stmt = $pdo->prepare($sql);
  $stmt->bindParam(':id', $customerId);
  $stmt->execute();

  // Return true if the login was successful.
  return true;
}