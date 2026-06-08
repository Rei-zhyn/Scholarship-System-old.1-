<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
session_start();

$student_no = trim($_POST['student_no'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$first_name = trim($_POST['first_name'] ?? '');
$middle_name = trim($_POST['middle_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$course_code = $_POST['course_id'] ?? ''; 
$year_level = $_POST['year_level'] ?? '';
$gpa = !empty($_POST['gpa']) ? floatval($_POST['gpa']) : null;
$contact_no = trim($_POST['contact_no'] ?? '');
$address = trim($_POST['address'] ?? '');

$errors = [];


if (empty($student_no)) {
    $errors[] = "Student number is required";
}
if (empty($last_name)) {
    $errors[] = "Last name is required";
}
if (empty($first_name)) {
    $errors[] = "First name is required";
}
if (empty($email)) {
    $errors[] = "Email address is required";
}
if (empty($password)) {
    $errors[] = "Password is required";
}
if (empty($confirm_password)) {
    $errors[] = "Please confirm your password";
}
if (empty($course_code)) {
    $errors[] = "Course is required";
}
if (empty($year_level)) {
    $errors[] = "Year level is required";
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format";
}

if (!empty($password) && strlen($password) < 6) {
    $errors[] = "Password must be at least 6 characters";
}

if ($password !== $confirm_password) {
    $errors[] = "Passwords do not match";
}

if (!empty($gpa) && ($gpa < 1.00 || $gpa > 2.50)) {
    $errors[] = "GPA must not be lower than 2.50";
}

$course_id = null;
if (empty($errors) && !empty($course_code)) {
    $stmt = $conn->prepare("SELECT course_id FROM courses WHERE course_code = ?");
    $stmt->bind_param("s", $course_code);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $course_id = $row['course_id'];
    } else {
        $errors[] = "Selected course does not exist";
    }
    $stmt->close();
}

if (empty($errors)) {
    $stmt = $conn->prepare("SELECT student_id FROM students WHERE student_no = ?");
    $stmt->bind_param("s", $student_no);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $errors[] = "Student number already exists";
    }
    $stmt->close();
}

if (empty($errors)) {
    $stmt = $conn->prepare("SELECT student_id FROM students WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $errors[] = "Email address already registered";
    }
    $stmt->close();
}

if (!empty($errors)) {
    $_SESSION['error'] = implode("<br>", $errors);
    header('Location: /SCHOLAR_DB/Auth/Student/registerForm.php');
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO students (student_no, last_name, first_name, middle_name, email, password_hash, course_id, year_level, gpa, contact_no, address) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssiiss", 
    $student_no, 
    $last_name, 
    $first_name, 
    $middle_name, 
    $email, 
    $password_hash, 
    $course_id,
    $year_level, 
    $gpa, 
    $contact_no, 
    $address
);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful! You can now login.";
    $stmt->close();
    $conn->close();
    header('Location: /SCHOLAR_DB/Auth/Student/registerForm.php');  
    exit;
}else {
    $_SESSION['error'] = "Registration failed: " . $stmt->error;
    $stmt->close();
    $conn->close();
    header('Location: /SCHOLAR_DB/Auth/Student/registerForm.php');
    exit;
}
?>