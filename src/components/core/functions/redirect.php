<?php

/**
 * Redirects the user to the specified URL and exit.
 */
function redirect($url) {
    header("Location: {$url}");
    exit();
}

/**
 * Redirects the user to the specified URL with the given message and exit.
 */
function messageRedirect($message, $url) {
    $_SESSION['message'] = $message;
    header("Location: {$url}");
    exit();
}