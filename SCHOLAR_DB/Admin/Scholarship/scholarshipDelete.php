<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (isset($_POST['scholarship_id'])) {
    $scholarship_id = $conn->real_escape_string($_POST['scholarship_id']);

    if ($conn->query("DELETE FROM scholarships WHERE scholarship_id='$scholarship_id'")) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Error: No Scholarship ID received.";
}
exit;