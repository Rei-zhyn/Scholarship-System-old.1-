<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (isset($_POST['application_id'])) {
    $application_id = $conn->real_escape_string($_POST['application_id']);

    if ($conn->query("DELETE FROM applications WHERE application_id='$application_id'")) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Error: No Application ID received";
}
exit;
?>