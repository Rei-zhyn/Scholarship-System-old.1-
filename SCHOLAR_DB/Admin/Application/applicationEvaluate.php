<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

header('Content-Type: application/json');

$response = ["success" => false];

if (!isset($_POST['application_id']) || !isset($_POST['action'])) {
    $response["error"] = "Missing required fields.";
    echo json_encode($response);
    exit;
}

$application_id = $conn->real_escape_string($_POST['application_id']);
$action         = $conn->real_escape_string($_POST['action']);
$remarks        = isset($_POST['remarks']) ? $conn->real_escape_string(trim($_POST['remarks'])) : '';

// Validate action
if (!in_array($action, ['approved', 'rejected'])) {
    $response["error"] = "Invalid action.";
    echo json_encode($response);
    exit;
}

// Get current application status and linked scholarship
$appQuery = $conn->query("
    SELECT a.status, a.scholarship_id, s.slots_available
    FROM applications a
    JOIN scholarships s ON a.scholarship_id = s.scholarship_id
    WHERE a.application_id = '$application_id'
");

if ($appQuery->num_rows === 0) {
    $response["error"] = "Application not found.";
    echo json_encode($response);
    exit;
}

$app = $appQuery->fetch_assoc();
$current_status   = $app['status'];
$scholarship_id   = $app['scholarship_id'];
$slots_available  = (int)$app['slots_available'];

// --------------------------------------SLOT FIX-------------------------------------------------
if ($action === 'approved' && $current_status !== 'approved') {
    if ($slots_available <= 0) {
        $response["error"] = "No slots available for this scholarship.";
        echo json_encode($response);
        exit;
    }

    // Subtract one slot
    $conn->query("
        UPDATE scholarships
        SET slots_available = slots_available - 1
        WHERE scholarship_id = '$scholarship_id'
    ");
}

//if rejected, slots woudlnt change
if ($action === 'rejected' && $current_status === 'approved') {
    $conn->query("
        UPDATE scholarships
        SET slots_available = slots_available + 1
        WHERE scholarship_id = '$scholarship_id'
    ");
}

// Update application status and remarks
$update = $conn->query("
    UPDATE applications
    SET status = '$action', remarks = '$remarks'
    WHERE application_id = '$application_id'
");

if ($update) {
    $response["success"] = true;
} else {
    $response["error"] = $conn->error;
}

echo json_encode($response);
exit;
?>