<?php
session_start();
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$chart = $_POST['chart'] ?? '';

if ($chart == 'applications_per_scholarship') {
    $status = $_POST['status'] ?? 'all';
    $statusCondition = "";
    if ($status != 'all') {
        $statusCondition = "WHERE a.status = '" . $conn->real_escape_string($status) . "'";
    }
    
    $result = $conn->query("
        SELECT s.scholarship_name, COUNT(a.application_id) as total
        FROM scholarships s
        LEFT JOIN applications a ON s.scholarship_id = a.scholarship_id
        $statusCondition
        GROUP BY s.scholarship_id
    ");
    
    $labels = [];
    $values = [];
    while ($row = $result->fetch_assoc()) {
        $labels[] = $row['scholarship_name'];
        $values[] = $row['total'];
    }
    
    echo json_encode(['labels' => $labels, 'values' => $values]);
    
} elseif ($chart == 'applications_by_status') {
    $courseId = $_POST['course_id'] ?? 'all';
    $courseCondition = "";
    if ($courseId != 'all') {
        $courseCondition = "AND s.course_id = " . intval($courseId);
    }
    
    $result = $conn->query("
        SELECT 
            SUM(CASE WHEN a.status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN a.status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN a.status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN a.status = 'withdrawn' THEN 1 ELSE 0 END) as withdrawn
        FROM applications a
        JOIN students s ON a.student_id = s.student_id
        WHERE 1=1 $courseCondition
    ");
    
    $data = $result->fetch_assoc();
    echo json_encode([
        'pending' => (int)$data['pending'],
        'approved' => (int)$data['approved'],
        'rejected' => (int)$data['rejected'],
        'withdrawn' => (int)$data['withdrawn']
    ]);
    
} elseif ($chart == 'monthly_trend') {
    $year = intval($_POST['year'] ?? date('Y'));
    
    $result = $conn->query("
        SELECT 
            MONTH(changed_at) as month_num,
            COUNT(*) as total
        FROM application_tracking
        WHERE YEAR(changed_at) = $year AND old_status IS NULL
        GROUP BY MONTH(changed_at)
        ORDER BY month_num
    ");
    
    $monthlyCounts = array_fill(0, 12, 0);
    while ($row = $result->fetch_assoc()) {
        $monthlyCounts[$row['month_num'] - 1] = $row['total'];
    }
    
    echo json_encode(['values' => $monthlyCounts]);
}

$conn->close();
?>