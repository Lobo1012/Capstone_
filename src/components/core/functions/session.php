<?php

/**
 * Start the session.
 * 
 * @return void.
 */
function startSession(): void {
  ini_set('session.use_only_cookies', 1);
  ini_set('session.use_strict_mode', 1);

  session_set_cookie_params([
    'lifetime' => 1800, // 30 minutes
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
  ]);

  session_start();

  if (!isset($_SESSION['last_regeneration']) || shouldRegenerateSessionId()) {
    regenerateSessionId();
  }

  // Make sure that the session ID is not null after session regeneration.
  if (session_id() === null) {
    session_id(uniqid('', true));
  }

  return true;
}

/**
 * Checks if the session ID should be regenerated.
 * 
 * @return void.
 */
function shouldRegenerateSessionId(): void {
  $interval = 60 * 30;
  return (time() - $_SESSION['last_regeneration']) >= $interval;
}

/**
 * Regenerates the session ID.
 * 
 * @return void.
 */
function regenerateSessionId(): void {
  session_regenerate_id();
  $_SESSION['last_regeneration'] = time();
}

startSession();