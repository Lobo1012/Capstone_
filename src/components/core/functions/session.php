<?php

// Start the session.
function startSession() {
    // Enable session usage only with cookies.
    ini_set('session.use_only_cookies', 1);
    // Enable strict session mode for added security.
    ini_set('session.use_strict_mode', 1);

    session_set_cookie_params([
        'lifetime' => 1800, // 30 minutes
        'path' => '/',
        'secure' => true, // Set this to true only if the website uses HTTPS.
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();

    // Check if the session ID needs to be regenerated.
    if (!isset($_SESSION['last_regeneration']) || shouldRegenerateSessionId()) {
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
    return (time() - $_SESSION['last_regeneration']) >= $interval;
}

// Regenerates the session ID.
function regenerateSessionId() {
    session_regenerate_id();
    $_SESSION['last_regeneration'] = time();
}

startSession();