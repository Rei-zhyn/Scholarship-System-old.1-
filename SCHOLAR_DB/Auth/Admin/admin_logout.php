<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_unset();
session_destroy();
header('Location: /SCHOLAR_DB/Home/index.php');
exit;
?>