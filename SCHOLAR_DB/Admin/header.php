<?php error_reporting(0); ini_set('display_errors', 0); ?>
<?php

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Home/index.php');
    exit;
}

$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$initials   = strtoupper(substr($admin_name, 0, 1));

// Detect which page is active for sidebar highlighting
$current = basename($_SERVER['PHP_SELF']);
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Top Scholar</title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Admin/admin.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<!-------------------------------------------SIDEBAR -------------------------------------------->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
            </svg>
        </div>
        <div class="sidebar-brand-text">
            <span class="brand-name">TOP SCHOLAR</span>
            <span class="brand-sub">Admin Panel</span>
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="profile-avatar"><?= htmlspecialchars($initials) ?></div>
        <div class="profile-info">
            <div class="profile-name"><?= htmlspecialchars($admin_name) ?></div>
            <div class="profile-role">Administrator</div>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="/SCHOLAR_DB/Admin/admin_dashboard.php"
               class="<?= ($current === 'admin_dashboard.php') ? 'active' : '' ?>">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Dashboard
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Admin/Application/application.php"
               class="<?= ($currentDir === 'Application') ? 'active' : '' ?>">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                </svg>
                Applications
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Admin/Scholarship/scholarship.php"
               class="<?= ($currentDir === 'Scholarship') ? 'active' : '' ?>">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                </svg>
                Scholarships
            </a>
        </li>

        <li>
            <a href="/SCHOLAR_DB/Admin/Students/students.php"
            class="<?= ($currentDir === 'Student') ? 'active' : '' ?>">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                Students
            </a>
        </li>

        <li>
            <a href="/SCHOLAR_DB/Auth/Student/registerForm.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                Add Student
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="/SCHOLAR_DB/Auth/Admin/admin_logout.php">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
            </svg>
            Logout
        </a>
    </div>
</aside>

<!------------------------------------------ MAIN CONTENT WRAPPER------------------------------------------->
<main class="main-content">
    <div class="topbar">
        <span class="topbar-title">
            <?php
            if ($currentDir === 'Application')  echo 'Applications';
            elseif ($currentDir === 'Scholarship') echo 'Scholarships';
            else echo 'Dashboard';
            ?>
        </span>
        <span class="topbar-greeting">Welcome, <?= htmlspecialchars($admin_name) ?>!</span>
    </div>
    <div class="page-body">