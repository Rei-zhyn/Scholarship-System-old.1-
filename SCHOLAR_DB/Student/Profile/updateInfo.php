<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');


$last_name = trim($_POST['last_name'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$middle_name = trim($_POST['middle_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$course_id = trim($_POST['course_id'] ?? '');
$year_level = trim($_POST['year_level'] ?? '');
$contact_no = trim($_POST['contact_no'] ?? '');
$address = trim($_POST['address'] ?? '');

$errors = [];


if (empty($last_name)) {
    $errors[] = "Last name is required";
}
if (empty($first_name)) {
    $errors[] = "First name is required";
}
if (empty($email)) {
    $errors[] = "Email is required";
}
if (empty($course_id)) {
    $errors[] = "Course is required";
}
if (empty($year_level)) {
    $errors[] = "Year level is required";
}
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

$stmt = $conn->prepare("SELECT student_id FROM students WHERE email = ? AND student_id != ?");
$stmt->bind_param("si", $email, $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $errors[] = "Email already used by another student";
}
$stmt->close();


$course_name = '';
$stmt = $conn->prepare("SELECT course_name FROM courses WHERE course_id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $errors[] = "Selected course does not exist";
} else {
    $course = $result->fetch_assoc();
    $course_name = $course['course_name'];
}
$stmt->close();

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode("<br>", $errors)]);
    exit;
}

// Update profile
$sql = "UPDATE students SET 
        last_name = ?, 
        first_name = ?, 
        middle_name = ?, 
        email = ?, 
        course_id = ?,
        year_level = ?,
        contact_no = ?, 
        address = ? 
        WHERE student_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssiissi", 
    $last_name, 
    $first_name, 
    $middle_name, 
    $email, 
    $course_id,
    $year_level,
    $contact_no, 
    $address, 
    $_SESSION['student_id']
);

if ($stmt->execute()) {
   
    $_SESSION['full_name'] = $first_name . ' ' . $last_name;
    $_SESSION['first_name'] = $first_name;
    $_SESSION['last_name'] = $last_name;
    $_SESSION['email'] = $email;
    $_SESSION['course_id'] = $course_id;
    $_SESSION['year_level'] = $year_level;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Profile updated successfully!',
        'course_name' => $course_name
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>