<?php
define('ROOT_PATH', $_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB');
define('INCLUDES_PATH', ROOT_PATH);
define('CONN_FILE', ROOT_PATH . '/conn.php');

if (file_exists(CONN_FILE)) {
    require_once(CONN_FILE);
} else {
    die("Database connection file not found at: " . CONN_FILE);
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>