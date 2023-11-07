<?php

// Redirects to the specified URL.
function redirect($url) {
    header("Location: {$url}");
    exit();
}

// Redirects to the specified URL with the given message and session status.
function redirectWithMessage($status, $message, $url) {
    $_SESSION[$status] = $message;
    header("Location: {$url}");
    exit();
}