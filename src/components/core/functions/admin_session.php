<?php

/**
 * The admin must have it's own session connection.
 */

// Start the session.
function startSession() {
    // Enable session usage only with cookies.
    ini_set('session.use_only_cookies', 1);
    // Enable strict session mode for added security.
    ini_set('session.use_strict_mode', 1);

    session_set_cookie_params([
        'lifetime' => 60 * 30, // The lifetime of the session cookie in seconds (5 minutes).
        'path' => '/', // The path on the server where the cookie will be available. '/' means it's available for the entire domain.
        'secure' => true, // If set to true, the cookie will only be sent over secure (HTTPS) connections.
        'httponly' => true, // If set to true, the cookie will be accessible only through the HTTP protocol, not through JavaScript.
        'samesite' => 'Lax' // The SameSite attribute of the cookie, set to 'Lax' for a more secure default behavior.
    ]);

    session_start();

    // Check if the session ID needs to be regenerated.
    if (!isset($_SESSION['admin_last_regeneration']) || shouldRegenerateSessionId()) {
        regenerateSessionId();
    }

    // Make sure that the session ID is not null after session regeneration.
    if (session_id() === '') {
        session_id(uniqid('', true));
    }
}

// Checks if the session ID should be regenerated.
function shouldRegenerateSessionId() {
    $interval = 60 * 30; // 30 minutes
    return (time() - $_SESSION['admin_last_regeneration']) >= $interval;
}

// Regenerates the session ID.
function regenerateSessionId() {
    session_regenerate_id();
    $_SESSION['admin_last_regeneration'] = time();
}

startSession();