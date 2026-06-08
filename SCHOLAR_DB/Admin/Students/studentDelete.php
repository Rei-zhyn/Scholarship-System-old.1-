<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (isset($_POST['student_id'])) {
    $student_id = $conn->real_escape_string($_POST['student_id']);

    if ($conn->query("DELETE FROM students WHERE student_id = '$student_id'")) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Error: No Student ID received";
}
exit;
?>