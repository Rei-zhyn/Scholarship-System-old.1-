<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

//UPDATE (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //Get POST data
    $scholarship_id   = $conn->real_escape_string($_POST['scholarship_id']);
    $scholarship_name = $conn->real_escape_string(trim($_POST['scholarship_name']));
    $description      = $conn->real_escape_string(trim($_POST['description']));
    $min_gpa          = $conn->real_escape_string($_POST['min_gpa']);
    $max_gpa          = $conn->real_escape_string($_POST['max_gpa']);
    $slots_available  = $conn->real_escape_string($_POST['slots_available']);
    $amount           = $conn->real_escape_string($_POST['amount']);
    $start_date       = $conn->real_escape_string($_POST['start_date']);
    $end_date         = $conn->real_escape_string($_POST['end_date']);

    //Validate scholarship name
    if (empty($scholarship_name)) {
        echo "Error: Scholarship name is required.";
        exit;
    }

    //Validate min GPA
    if (!is_numeric($min_gpa)) {
        echo "Error: Min GPA must be a numeric value.";
        exit;
    }
    if (!preg_match("/^\d+\.\d{2}$/", $min_gpa)) {
        echo "Error: Min GPA must have exactly 2 decimal places (e.g. 3.00).";
        exit;
    }
    if ($min_gpa < 1.00 || $min_gpa > 3.00) {
        echo "Error: Min GPA must be between 1.00 and 3.00.";
        exit;
    }

    //Validate max GPA
    if (!is_numeric($max_gpa)) {
        echo "Error: Max GPA must be a numeric value.";
        exit;
    }
    if (!preg_match("/^\d+\.\d{2}$/", $max_gpa)) {
        echo "Error: Max GPA must have exactly 2 decimal places (e.g. 1.00).";
        exit;
    }
    if ($max_gpa < 1.00 || $max_gpa > 3.00) {
        echo "Error: Max GPA must be between 1.00 and 3.00.";
        exit;
    }

    //minimum gpa must not be higher than max gpa
    if ((float)$min_gpa <= (float)$max_gpa) {
        echo "Error: Min GPA (lowest accepted, e.g. 3.00) must be greater than Max GPA (best grade, e.g. 1.00).";
        exit;
    }

    //Validate slots
    if (!is_numeric($slots_available) || (int)$slots_available < 1) {
        echo "Error: Slots available must be a whole number greater than 0.";
        exit;
    }

    //Validate amount
    if (empty($amount)) {
        echo "Error: Amount is required.";
        exit;
    }
    if (!is_numeric($amount)) {
        echo "Error: Amount must be a numeric value.";
        exit;
    }
    if ($amount <= 0) {
        echo "Error: Amount must be greater than 0.";
        exit;
    }
    if (!preg_match("/^\d+(\.\d{1,2})?$/", $amount)) {
        echo "Error: Amount must have at most 2 decimal places (e.g. 15000.00).";
        exit;
    }

    //Validate dates if provided
    if (!empty($start_date) && !empty($end_date)) {
        if (strtotime($end_date) <= strtotime($start_date)) {
            echo "Error: End date must be after the start date.";
            exit;
        }
    }

    //Check scholarship exists
    $check = $conn->query("
        SELECT scholarship_id FROM scholarships
        WHERE scholarship_id = '$scholarship_id'
    ");
    if ($check->num_rows === 0) {
        echo "Error: Scholarship not found.";
        exit;
    }

    //Prevent duplicate name
    $dupCheck = $conn->query("
        SELECT scholarship_id FROM scholarships
        WHERE scholarship_name = '$scholarship_name'
        AND scholarship_id != '$scholarship_id'
    ");
    if ($dupCheck->num_rows > 0) {
        echo "Error: Another scholarship with this name already exists.";
        exit;
    }

    //daate fields
    $start_val = !empty($start_date) ? "'$start_date'" : "NULL";
    $end_val   = !empty($end_date)   ? "'$end_date'"   : "NULL";

    //Update
    $update = $conn->query("
        UPDATE scholarships SET
            scholarship_name = '$scholarship_name',
            description      = '$description',
            min_gpa          = '$min_gpa',
            max_gpa          = '$max_gpa',
            slots_available  = '$slots_available',
            amount           = '$amount',
            start_date       = $start_val,
            end_date         = $end_val
        WHERE scholarship_id = '$scholarship_id'
    ");

    if ($update) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }

    exit;
}

//retrieve
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['scholarship_id'])) {

    $scholarship_id = $conn->real_escape_string($_GET['scholarship_id']);

    $query = $conn->query("
        SELECT
            scholarship_id,
            scholarship_name,
            description,
            min_gpa,
            max_gpa,
            slots_available,
            amount,
            start_date,
            end_date
        FROM scholarships
        WHERE scholarship_id = '$scholarship_id'
    ");

    if ($query->num_rows === 0) {
        echo json_encode(['error' => 'Scholarship not found']);
        exit;
    }

    echo json_encode($query->fetch_assoc());
    exit;
}