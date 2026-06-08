<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get POST data
    $application_id = $conn->real_escape_string($_POST['application_id']);
    $student_id     = $conn->real_escape_string($_POST['student_id']);
    $scholarship_id = $conn->real_escape_string($_POST['scholarship_id']);
    $gpa_at_apply   = $conn->real_escape_string($_POST['gpa_at_apply']);
    $academic_year  = $conn->real_escape_string($_POST['academic_year']);
    $status         = $conn->real_escape_string($_POST['status']);

    //Validate ulet parang sa add
    if (!is_numeric($gpa_at_apply)) {
        echo "Error: GPA must be a numeric value.";
        exit;
    }
    if (!preg_match("/^\d+\.\d{2}$/", $gpa_at_apply)) {
        echo "Error: GPA must have exactly 2 decimal places (e.g. 2.75).";
        exit;
    }
    if ($gpa_at_apply <= 0.99 || $gpa_at_apply > 3.00) {
        echo "Error: GPA must be greater or equal than 1.00 and at most 3.00.";
        exit;
    }

    // Fetch old status(yung para bago mo i edit andun parin yung luma)
    // Also fetch the old scholarship_id in case it changed, so we can adjust slots on the right scholarship
    $old = $conn->query("
        SELECT status, scholarship_id FROM applications
        WHERE application_id='$application_id'
    ")->fetch_assoc();

    if (!$old) {
        die("Error: Application not found!");
    }
    $old_status        = $old['status'];
    $old_scholarship_id = $old['scholarship_id'];

    // compute if requirements are met
    $sch = $conn->query("
        SELECT min_gpa, max_gpa, slots_available FROM scholarships
        WHERE scholarship_id='$scholarship_id'
    ")->fetch_assoc();
    $is_eligible = ($gpa_at_apply >= $sch['max_gpa'] && $gpa_at_apply <= $sch['min_gpa']) ? 1 : 0;

// ----------------------------------SLOT FIX-------------------------------------------

    //subtract a slot from the new scholarship
    if ($status === 'approved' && $old_status !== 'approved') {
        if ((int)$sch['slots_available'] <= 0) {
            echo "Error: No slots available for this scholarship.";
            exit;
        }
        $conn->query("
            UPDATE scholarships
            SET slots_available = slots_available - 1
            WHERE scholarship_id = '$scholarship_id'
        ");
    }

    if ($old_status === 'approved' && $status !== 'approved') {
        $conn->query("
            UPDATE scholarships
            SET slots_available = slots_available + 1
            WHERE scholarship_id = '$old_scholarship_id'
        ");
    }

    // return slot to old scholarship, subtract from new one
    if ($status === 'approved' && $old_status === 'approved' && $scholarship_id !== $old_scholarship_id) {
        $conn->query("
            UPDATE scholarships
            SET slots_available = slots_available + 1
            WHERE scholarship_id = '$old_scholarship_id'
        ");
        if ((int)$sch['slots_available'] <= 0) {
            echo "Error: No slots available for the new scholarship.";
            exit;
        }
        $conn->query("
            UPDATE scholarships
            SET slots_available = slots_available - 1
            WHERE scholarship_id = '$scholarship_id'
        ");
    }

    // Update application
    $update = $conn->query("
        UPDATE applications SET
            student_id     = '$student_id',
            scholarship_id = '$scholarship_id',
            gpa_at_apply   = '$gpa_at_apply',
            academic_year  = '$academic_year',
            status         = '$status',
            is_eligible    = '$is_eligible'
        WHERE application_id = '$application_id'
    ");

    if ($update) {
        // change status
        if ($old_status !== $status) {
            $admin_id = $conn->real_escape_string($_SESSION['admin_id'] ?? 0);
            $conn->query("
                INSERT INTO application_tracking
                    (application_id, updated_by, old_status, new_status)
                VALUES ('$application_id', '$admin_id', '$old_status', '$status')
            ");
        }
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }

    exit;
}

// retrieve application id
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['application_id'])) {

    $application_id = $conn->real_escape_string($_GET['application_id']);

    $query = $conn->query("
        SELECT application_id, student_id, scholarship_id,
               gpa_at_apply, academic_year, status
        FROM applications
        WHERE application_id='$application_id'
    ");

    if ($query->num_rows === 0) {
        echo json_encode(['error' => 'Application not found']);
        exit;
    }

    echo json_encode($query->fetch_assoc());
    exit;
}