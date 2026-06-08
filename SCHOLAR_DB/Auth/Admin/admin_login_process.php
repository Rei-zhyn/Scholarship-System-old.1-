<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please enter credentials.']);
    exit;
}

if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
    $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->bind_param("s", $login);
} else {
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $login);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $admin = $result->fetch_assoc();
    
    if (password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['admin_name'] = $admin['full_name'];
        
        echo json_encode(['success' => true, 'redirect' => '/SCHOLAR_DB/Admin/admin_dashboard.php']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid credentials.']);
exit;
?>