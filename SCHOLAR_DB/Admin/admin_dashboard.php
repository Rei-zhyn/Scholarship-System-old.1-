<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Home/index.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

$admin_name = $_SESSION['admin_name'] ?? 'Admin';
$admin_email = $_SESSION['admin_email'] ?? '';
$initials = strtoupper(substr($admin_name, 0, 1));

// Get statistics
$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
$total_applications = $conn->query("SELECT COUNT(*) as count FROM applications")->fetch_assoc()['count'];
$pending_applications = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'pending'")->fetch_assoc()['count'];
$total_scholarships = $conn->query("SELECT COUNT(*) as count FROM scholarships")->fetch_assoc()['count'];
$approved_applications = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'approved'")->fetch_assoc()['count'];
$rejected_applications = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'rejected'")->fetch_assoc()['count'];
$withdrawn_applications = $conn->query("SELECT COUNT(*) as count FROM applications WHERE status = 'withdrawn'")->fetch_assoc()['count'];

// Get courses for filter dropdown
$courses = $conn->query("SELECT course_id, course_code, course_name FROM courses ORDER BY course_name");
$courseList = [];
while($course = $courses->fetch_assoc()) {
    $courseList[] = $course;
}

// Get available years for trend chart
$availableYears = $conn->query("SELECT DISTINCT YEAR(changed_at) as year FROM application_tracking UNION SELECT YEAR(NOW()) as year ORDER BY year DESC");
$years = [];
while($year = $availableYears->fetch_assoc()) {
    $years[] = $year['year'];
}

$months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Top Scholar</title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link rel="stylesheet" href="/SCHOLAR_DB/Student/studentInfo.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 20px;
            margin-top: 30px;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        .stat-number {
            font-size: 32px;
            font-weight: 900;
            color: var(--navy);
        }
        .stat-label {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 5px;
        }
        .stat-icon {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .chart-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .chart-row-full {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            margin-top: 30px;
        }
        .chart-box {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .chart-box-full {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
        }
        .chart-title {
            font-family: 'Merriweather', serif;
            font-size: 14px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--border);
            text-align: center;
        }
        .chart-filter {
            margin-bottom: 15px;
            text-align: right;
        }
        .chart-filter select {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--border);
            background: white;
            font-size: 12px;
            cursor: pointer;
        }
        .chart-filter label {
            font-size: 12px;
            margin-right: 8px;
            color: var(--text-muted);
        }
        canvas {
            max-height: 300px;
            width: 100% !important;
        }
        .chart-box-full canvas {
            max-height: 350px;
        }
        .admin-quick-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 40px;
        }
        .quick-link-card {
            background: white;
            border-radius: 12px;
            padding: 22px;
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .quick-link-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            border-color: var(--blue);
        }
        .quick-link-icon {
            width: 50px;
            height: 50px;
            background: var(--blue-pale);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .quick-link-content h3 {
            font-size: 16px;
            margin-bottom: 4px;
        }
        .quick-link-content p {
            font-size: 12px;
            color: var(--text-muted);
        }
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .chart-row {
                grid-template-columns: 1fr;
            }
            .admin-quick-links {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!---------------------------------------------------SIDEBAR --------------------------------------------------->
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
            <a href="/SCHOLAR_DB/Admin/admin_dashboard.php" class="active">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Dashboard
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Admin/Application/application.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                </svg>
                Applications
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Admin/Scholarship/scholarship.php">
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
        <span class="topbar-greeting">Welcome back, <?= htmlspecialchars($admin_name) ?>!</span>
    </div>

    <div class="page-body">
        <!-- Welcome Hero -->
        <div class="welcome-card">
            <div class="welcome-label">Admin Portal</div>
            <div class="welcome-name">Hello, <?= htmlspecialchars($admin_name) ?>!</div>
            <div class="welcome-sub">
                Manage scholarships, review applications, and oversee student records from your admin dashboard.
            </div>
        </div>

        <!--------------------------------------------------- Statistics Grid - 6 in one row --------------------------------------------------->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <div class="stat-number"><?= $total_students ?></div>
                <div class="stat-label">Total Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">📄</div>
                <div class="stat-number"><?= $total_applications ?></div>
                <div class="stat-label">Total Applications</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-number"><?= $pending_applications ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-number"><?= $approved_applications ?></div>
                <div class="stat-label">Approved</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">❌</div>
                <div class="stat-number"><?= $rejected_applications ?></div>
                <div class="stat-label">Rejected</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🏆</div>
                <div class="stat-number"><?= $total_scholarships ?></div>
                <div class="stat-label">Active Scholarships</div>
            </div>
        </div>

        <div class="chart-row">
            <!--------------------------------------------------- Applications per Scholarship with Status Filter --------------------------------------------------->
            <div class="chart-box">
                <div class="chart-title">Applications per Scholarship</div>
                <div class="chart-filter">
                    <label>Filter by Status:</label>
                    <select id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="withdrawn">Withdrawn</option>
                    </select>
                </div>
                <canvas id="appChart"></canvas>
            </div>

            <!--------------------------------------------------- Applications by Status with Course Filter --------------------------------------------------->
            <div class="chart-box">
                <div class="chart-title">Applications by Status</div>
                <div class="chart-filter">
                    <label>Filter by Course:</label>
                    <select id="courseFilter">
                        <option value="all">All Courses</option>
                        <?php foreach($courseList as $course): ?>
                            <option value="<?= $course['course_id'] ?>">
                                <?= htmlspecialchars($course['course_code']) ?> - <?= htmlspecialchars($course['course_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!--------------------------------------------------- Monthly Applications Trend  --------------------------------------------------->
        <div class="chart-row-full">
            <div class="chart-box-full">
                <div class="chart-title">Monthly Applications Trend</div>
                <div class="chart-filter">
                    <label>Filter by Year:</label>
                    <select id="yearFilter">
                        <?php foreach($years as $year): ?>
                            <option value="<?= $year ?>"><?= $year ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="admin-quick-links">
            <a href="/SCHOLAR_DB/Admin/Application/application.php" class="quick-link-card">
                <div class="quick-link-icon">📋</div>
                <div class="quick-link-content">
                    <h3>Manage Applications</h3>
                    <p>View, evaluate, and process student scholarship applications</p>
                </div>
            </a>
            <a href="/SCHOLAR_DB/Admin/Scholarship/scholarship.php" class="quick-link-card">
                <div class="quick-link-icon">🏆</div>
                <div class="quick-link-content">
                    <h3>Manage Scholarships</h3>
                    <p>Add, edit, or remove scholarship programs and requirements</p>
                </div>
            </a>
        </div>
    </div>
</main>

<script>
// Chart instances
var appChart, statusChart, trendChart;
var months = <?php echo json_encode($months); ?>;

// Load Applications per Scholarship Chart
function loadApplicationsChart(status) {
    $.ajax({
        url: 'ajax_chart_data.php',
        type: 'POST',
        data: { chart: 'applications_per_scholarship', status: status },
        dataType: 'json',
        success: function(data) {
            var ctx = document.getElementById('appChart').getContext('2d');
            if (appChart) appChart.destroy();
            appChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'Number of Applications',
                        data: data.values,
                        backgroundColor: '#2C365A',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    });
}

// Load Status Chart
function loadStatusChart(courseId) {
    $.ajax({
        url: 'ajax_chart_data.php',
        type: 'POST',
        data: { chart: 'applications_by_status', course_id: courseId },
        dataType: 'json',
        success: function(data) {
            var ctx = document.getElementById('statusChart').getContext('2d');
            if (statusChart) statusChart.destroy();
            statusChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Pending', 'Approved', 'Rejected', 'Withdrawn'],
                    datasets: [{
                        data: [data.pending, data.approved, data.rejected, data.withdrawn],
                        backgroundColor: ['#E8A317', '#2C365A', '#5a6e8a', '#8a9bb5'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        }
    });
}

// Load Monthly Trend Chart
function loadTrendChart(year) {
    $.ajax({
        url: 'ajax_chart_data.php',
        type: 'POST',
        data: { chart: 'monthly_trend', year: year },
        dataType: 'json',
        success: function(data) {
            var ctx = document.getElementById('trendChart').getContext('2d');
            if (trendChart) trendChart.destroy();
            trendChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Applications Submitted',
                        data: data.values,
                        borderColor: '#2C365A',
                        backgroundColor: 'rgba(44, 54, 90, 0.1)',
                        tension: 0.3,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    });
}

// Filter change handlers (no page reload)
$('#statusFilter').change(function() {
    loadApplicationsChart($(this).val());
});

$('#courseFilter').change(function() {
    loadStatusChart($(this).val());
});

$('#yearFilter').change(function() {
    loadTrendChart($(this).val());
});

// Initial load
$(document).ready(function() {
    loadApplicationsChart('all');
    loadStatusChart('all');
    loadTrendChart($('#yearFilter').val());
});

// Logout Modal Functions
function showLogoutModal() {
    document.getElementById('logoutModal').style.display = 'flex';
}

function closeLogoutModal() {
    document.getElementById('logoutModal').style.display = 'none';
}

    function proceedLogout() {
    window.location.href = '/SCHOLAR_DB/Auth/Admin/admin_logout.php';
}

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
        <p class="logout-modal-message">Are you sure you want to logout from your admin account?</p>
        <div class="logout-modal-buttons">
            <button onclick="closeLogoutModal()" class="logout-modal-cancel">Cancel</button>
            <button onclick="proceedLogout()" class="logout-modal-confirm">Log Out</button>
        </div>
    </div>
</div>

</body>
</html>