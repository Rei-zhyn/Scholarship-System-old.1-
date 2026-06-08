<?php
session_start();

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Auth/Student/StudentLoginForm.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

$stmt = $conn->prepare("SELECT s.*, c.course_name FROM students s 
                        LEFT JOIN courses c ON s.course_id = c.course_id 
                        WHERE s.student_id = ?");
$stmt->bind_param("i", $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header('Location: /SCHOLAR_DB/Auth/Student/StudentloginForm.php');
    exit;
}

$student = $result->fetch_assoc();
$stmt->close();
$conn->close();

$initials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link rel="stylesheet" href="/SCHOLAR_DB/Student/studentInfo.css">
     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Dashboard — <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
</head>
<body>
    <style>
        .logout-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.logout-modal-content {
    background: white;
    border-radius: 16px;
    padding: 30px;
    max-width: 400px;
    width: 90%;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: modalFadeIn 0.3s ease;
}

.logout-modal-icon {
    width: 70px;
    height: 70px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
}

.logout-modal-title {
    margin-bottom: 10px;
    color: #1e293b;
    font-size: 22px;
    margin: 0 0 10px 0;
}

.logout-modal-message {
    margin-bottom: 25px;
    color: #64748b;
    line-height: 1.6;
}

.logout-modal-buttons {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.logout-modal-cancel {
    background: #e2e8f0;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    color: #475569;
    transition: background 0.2s;
}

.logout-modal-cancel:hover {
    background: #cbd5e1;
}

.logout-modal-confirm {
    background: #dc2626;
    color: white;
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}

.logout-modal-confirm:hover {
    background: #b91c1c;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
    </style>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
        </div>
        <div class="sidebar-brand-text">
            <span class="brand-name">TOP SCHOLAR</span>
            <span class="brand-sub">Management System</span>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="profile-avatar"><?= htmlspecialchars($initials) ?></div>
        <div class="profile-info">
            <div class="profile-name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
            <div class="profile-role">Student</div>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="/SCHOLAR_DB/Student/Dashboard/dashboard.php" class="active">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Home
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Profile/studentInfo.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                Student Information
            </a>
        </li>
        <li>
            <!-- pa edit na langg -->
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarships.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                </svg>
                Scholarship
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarshipStatus.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                </svg>
                Status
            </a>
        </li>
    </ul>

   <div class="sidebar-footer">
    <a href="#" onclick="showLogoutModal(); return false;">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
        </svg>
        Logout
    </a>
</div>

</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main-content">

    <div class="topbar">
        <span class="topbar-title">Dashboard</span>
        <span class="topbar-greeting">Welcome back, <?= htmlspecialchars($student['first_name']) ?>!</span>
    </div>

    <div class="page-body">

        <!-- Welcome Hero -->
        <div class="welcome-card">
            <div class="welcome-label">Student Portal</div>
            <div class="welcome-name">Hello, <?= htmlspecialchars($student['first_name']) ?>!</div>
            <div class="welcome-sub">
                <?= htmlspecialchars($student['course_name'] ?? 'Welcome to your student dashboard') ?> &mdash; Manage your information and track your academic progress.
            </div>
        </div>

        <div class="quick-grid">

            <a href="/SCHOLAR_DB/Student/Profile/studentInfo.php" class="quick-card">
                <div class="quick-card-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </div>
                <div>
                    <div class="quick-card-title">My Profile</div>
                    <div class="quick-card-desc">View and update your personal information and contact details.</div>
                </div>
            </a>

            <a href="/SCHOLAR_DB/Student/Scholarship/scholarshipStatus.php" class="quick-card">
                <div class="quick-card-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                    </svg>
                </div>
                <div>
                    <div class="quick-card-title">Scholar Status</div>
                    <div class="quick-card-desc">Check your scholarship standing and renewal requirements.</div>
                </div>
            </a>

        </div>
</main>
<script>
// Logout Modal Functions
function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

function proceedLogout() {
    window.location.href = '/SCHOLAR_DB/Auth/Student/StudentLogout.php';
}

// Close modal when clicking outside
window.onclick = function(event) {
    var modal = document.getElementById('logoutModal');
    if (event.target === modal) {
        closeLogoutModal();
    }

}
</script>
<div id="logoutModal" class="logout-modal">
    <div class="logout-modal-content">
        <div class="logout-modal-icon">
            <svg width="35" height="35" viewBox="0 0 24 24" fill="#dc2626" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/>
            </svg>
        </div>
        <h3 class="logout-modal-title">Confirm Log Out</h3>
        <p class="logout-modal-message">Are you sure you want to logout from your account? You will need to login again to access your dashboard.</p>
        <div class="logout-modal-buttons">
            <button onclick="closeLogoutModal()" class="logout-modal-cancel">Cancel</button>
            <button onclick="proceedLogout()" class="logout-modal-confirm">Log Out</button>
        </div>
    </div>
</div>
</body>
</html>