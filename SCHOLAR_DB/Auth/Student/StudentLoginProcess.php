<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');


$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'Please enter your email/student number and password.'
    ]);
    exit;
}

if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");
    $stmt->bind_param("s", $login);
} else {
    $stmt = $conn->prepare("SELECT * FROM students WHERE student_no = ?");
    $stmt->bind_param("s", $login);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $student = $result->fetch_assoc();
    
    if (password_verify($password, $student['password_hash'])) {
    
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_id'] = $student['student_id'];
        $_SESSION['student_no'] = $student['student_no'];
        $_SESSION['full_name'] = $student['first_name'] . ' ' . $student['last_name'];
        $_SESSION['first_name'] = $student['first_name'];
        $_SESSION['last_name'] = $student['last_name'];
        $_SESSION['email'] = $student['email'];
        $_SESSION['course_id'] = $student['course_id'];
        $_SESSION['year_level'] = $student['year_level'];
        $_SESSION['login_time'] = time();
        
        echo json_encode([
            'success' => true,
            'redirect' => '/SCHOLAR_DB/Student/Dashboard/dashboard.php'
        ]);
        exit;
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid email/student number or password.'
        ]);
        exit;
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email/student number or password.'
    ]);
    exit;
}

$stmt->close();
$conn->close();
?>