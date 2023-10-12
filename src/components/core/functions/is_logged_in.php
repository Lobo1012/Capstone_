<?php

declare(strict_types=1);

require_once __DIR__ . '/redirect.php';

/**
 * Checks if the session is set.
 *
 * @param string $id The session ID.
 * @param string $path The path to redirect to if the session is set.
 *
 * @return void
 */
function loggedIn(int $id, string $path): void {
    if (isset($_SESSION[$id])) {
        redirect($path);
    }
}

/**
 * Checks if the session is not set.
 *
 * @param string $id The session ID.
 * @param string $path The path to redirect to if the session is not set.
 *
 * @return void
 */
function notLoggedIn(int $id, string $path): void {
    if (!isset($_SESSION[$id])) {
        redirect($path);
    }
}