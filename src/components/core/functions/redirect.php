<?php

/**
 * Redirects to the specified URL.
 *
 * @param string $url The URL to redirect to.
 * 
 * @return void.
 */
function redirect($url) {
    header("Location: {$url}");
    exit();
}


/**
 * Redirects to the specified URL with the given message and session status.
 *
 * @param string $status The session status to set.
 * @param string $message The message to set in the session.
 * @param string $url The URL to redirect to.
 * 
 * @return void.
 */
function redirectWithMessage($status, $message, $url) {
    $_SESSION[$status] = $message;
    header("Location: {$url}");
    exit();
}