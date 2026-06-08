<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

header('Content-Type: application/json');

$response = ["success" => false];

//Get POST data
$scholarship_name = $conn->real_escape_string(trim($_POST['scholarship_name']));
$description      = $conn->real_escape_string(trim($_POST['description']));
$min_gpa          = $conn->real_escape_string($_POST['min_gpa']);
$max_gpa          = $conn->real_escape_string($_POST['max_gpa']);
$slots_available  = $conn->real_escape_string($_POST['slots_available']);
$amount           = $conn->real_escape_string($_POST['amount']);
$start_date       = $conn->real_escape_string($_POST['start_date']);
$end_date         = $conn->real_escape_string($_POST['end_date']);

//Validate scholarship name (required)
if (empty($scholarship_name)) {
    $response["error"] = "Scholarship name is required.";
    echo json_encode($response);
    exit;
}

//Validate min GPA
if (!is_numeric($min_gpa)) {
    $response["error"] = "Min GPA must be a numeric value.";
    echo json_encode($response);
    exit;
}
if (!preg_match("/^\d+\.\d{2}$/", $min_gpa)) {
    $response["error"] = "Min GPA must have exactly 2 decimal places (e.g. 3.00).";
    echo json_encode($response);
    exit;
}
if ($min_gpa < 1.00 || $min_gpa > 3.00) {
    $response["error"] = "Min GPA must be between 1.00 and 3.00.";
    echo json_encode($response);
    exit;
}

//Validate max GPA
if (!is_numeric($max_gpa)) {
    $response["error"] = "Max GPA must be a numeric value.";
    echo json_encode($response);
    exit;
}
if (!preg_match("/^\d+\.\d{2}$/", $max_gpa)) {
    $response["error"] = "Max GPA must have exactly 2 decimal places (e.g. 1.00).";
    echo json_encode($response);
    exit;
}
if ($max_gpa < 1.00 || $max_gpa > 3.00) {
    $response["error"] = "Max GPA must be between 1.00 and 3.00.";
    echo json_encode($response);
    exit;
}

//minimum gpa must not be higher than max gpa
if ((float)$min_gpa <= (float)$max_gpa) {
    $response["error"] = "Min GPA (lowest accepted, e.g. 3.00) must be greater than Max GPA (best grade, e.g. 1.00).";
    echo json_encode($response);
    exit;
}

//Validate slots
if (!is_numeric($slots_available) || (int)$slots_available < 1) {
    $response["error"] = "Slots available must be a whole number greater than 0.";
    echo json_encode($response);
    exit;
}

//Validate amount (required, numeric, not zero)
if (empty($amount)) {
    $response["error"] = "Amount is required.";
    echo json_encode($response);
    exit;
}
if (!is_numeric($amount)) {
    $response["error"] = "Amount must be a numeric value.";
    echo json_encode($response);
    exit;
}
if ($amount <= 0) {
    $response["error"] = "Amount must be greater than 0.";
    echo json_encode($response);
    exit;
}
if (!preg_match("/^\d+(\.\d{1,2})?$/", $amount)) {
    $response["error"] = "Amount must have at most 2 decimal places (e.g. 15000.00).";
    echo json_encode($response);
    exit;
}

//validate ng dates
if (!empty($start_date) && !empty($end_date)) {
    if (strtotime($end_date) <= strtotime($start_date)) {
        $response["error"] = "End date must be after the start date.";
        echo json_encode($response);
        exit;
    }
}

// prevent duplication of scholarship names
$check = $conn->query("
    SELECT scholarship_id FROM scholarships
    WHERE scholarship_name = '$scholarship_name'
");
if ($check->num_rows > 0) {
    $response["error"] = "A scholarship with this name already exists.";
    echo json_encode($response);
    exit;
}

// date fields
$start_val = !empty($start_date) ? "'$start_date'" : "NULL";
$end_val   = !empty($end_date)   ? "'$end_date'"   : "NULL";

//Insert
$insert = $conn->query("
    INSERT INTO scholarships
        (scholarship_name, description, min_gpa, max_gpa, slots_available, amount, start_date, end_date)
    VALUES
        ('$scholarship_name', '$description', '$min_gpa', '$max_gpa', '$slots_available', '$amount', $start_val, $end_val)
");

if ($insert) {
    $response["success"] = true;
} else {
    $response["error"] = $conn->error;
}

echo json_encode($response);
exit;