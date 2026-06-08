<?php
session_start();
session_unset();
session_destroy();
header('Location: /SCHOLAR_DB/Home/index.php');
exit;
?>