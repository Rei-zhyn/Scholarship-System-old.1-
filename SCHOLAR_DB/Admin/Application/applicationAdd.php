<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

header('Content-Type: application/json');

$response = ["success" => false];

// Get POST data
$student_id     = $conn->real_escape_string($_POST['student_id']);
$scholarship_id = $conn->real_escape_string($_POST['scholarship_id']);
$gpa_at_apply   = $conn->real_escape_string($_POST['gpa_at_apply']);
$academic_year  = $conn->real_escape_string($_POST['academic_year']);
$status         = $conn->real_escape_string($_POST['status']);

// Validate GPA — dat number, exactly 2 decimal places, between 1.00 and 3.00 kasi yung yung pede lang diba?
if (!is_numeric($gpa_at_apply)) {
    $response["error"] = "GPA must be a numeric value.";
    echo json_encode($response);
    exit;
}
if (!preg_match("/^\d+\.\d{2}$/", $gpa_at_apply)) {
    $response["error"] = "GPA must have exactly 2 decimal places (e.g. 2.75).";
    echo json_encode($response);
    exit;
}
if ($gpa_at_apply <= 0.99 || $gpa_at_apply > 3.00) {
    $response["error"] = "GPA must be greater or equal than 1.00 and at most 3.00.";
    echo json_encode($response);
    exit;
}

// Prevent duplicate applications
$check = $conn->query("
    SELECT application_id FROM applications
    WHERE student_id='$student_id'
    AND scholarship_id='$scholarship_id'
    AND academic_year='$academic_year'
");

if ($check->num_rows > 0) {
    $response["error"] = "This student already applied for this scholarship in this academic year.";
    echo json_encode($response);
    exit;
}

// titingnan kung pasok sa sa min and max gpa
$sch = $conn->query("
    SELECT min_gpa, max_gpa, slots_available FROM scholarships
    WHERE scholarship_id='$scholarship_id'
")->fetch_assoc();
$is_eligible = ($gpa_at_apply >= $sch['max_gpa'] && $gpa_at_apply <= $sch['min_gpa']) ? 1 : 0;

// subtract a slot
if ($status === 'approved') {
    if ((int)$sch['slots_available'] <= 0) {
        $response["error"] = "No slots available for this scholarship.";
        echo json_encode($response);
        exit;
    }
    $conn->query("
        UPDATE scholarships
        SET slots_available = slots_available - 1
        WHERE scholarship_id = '$scholarship_id'
    ");
}

// insert application
$insert = $conn->query("
    INSERT INTO applications
        (student_id, scholarship_id, gpa_at_apply, academic_year, status, is_eligible)
    VALUES
        ('$student_id','$scholarship_id','$gpa_at_apply','$academic_year','$status','$is_eligible')
");

if ($insert) {
    $new_id = $conn->insert_id;

    $conn->query("
        INSERT INTO application_tracking
            (application_id, updated_by, old_status, new_status)
        VALUES ('$new_id', NULL, NULL, 'pending')
    ");

    $response["success"] = true;
} else {
    $response["error"] = $conn->error;
}

echo json_encode($response);
exit;