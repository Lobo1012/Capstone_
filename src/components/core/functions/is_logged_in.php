<?php

require_once __DIR__ . '/redirect.php';

/**
 * function to check if the session is set
 */
function loggedIn($id, $path) {
    if (isset($_SESSION[$id])) {
        redirect($path);
    }
}

/**
 * function to check if the session is not set.
 */
function notLoggedIn($id, $path) {
    if (!isset($_SESSION[$id])) {
        redirect($path);
    }
}