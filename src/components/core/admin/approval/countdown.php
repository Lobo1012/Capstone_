<?php

require_once __DIR__ . '/../../../../Database/conn.php';
require_once __DIR__ . '/approval.php';

// Get the countdown value.
$countdown == getCountdownValue();

// Calculate the remaining time in the countdown.
$remaining_time = $countdown - time();

// Convert the remaining time to a human-readable format.
$days = (int) floor($remaining_time / (24 * 3600));
$hours = (int) floor(($remaining_time % (24 * 3600)) / 3600);
$minutes = (int) floor(($remaining_time % 3600) / 60);

// Display the countdown timer.
echo <<<HTML
  <div class="countdown">
    <h2>Your approval request will expire in:</h2>
    <div class="time">
      <span id="days">$days</span> days
      <span id="hours">$hours</span> hours
      <span id="minutes">$minutes</span> minutes
    </div>
  </div>
HTML;

// Close the database connection.
$pdo = null;