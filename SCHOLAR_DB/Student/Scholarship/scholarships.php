<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Auth/Student/loginForm.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

// Fetch student info for sidebar
$stmt = $conn->prepare("SELECT s.*, c.course_name FROM students s 
                        LEFT JOIN courses c ON s.course_id = c.course_id 
                        WHERE s.student_id = ?");
$stmt->bind_param("i", $_SESSION['student_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header('Location: /SCHOLAR_DB/Auth/Student/loginForm.php');
    exit;
}

$student = $result->fetch_assoc();
$stmt->close();

$initials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));

// Fetch scholarships
$sql = "SELECT * FROM scholarships ORDER BY scholarship_name ASC";
$result = $conn->query($sql);

$scholarships = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $scholarships[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link rel="stylesheet" href="/SCHOLAR_DB/Student/studentInfo.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Scholarships -- <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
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
        .scholarships-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 24px;
        }

        .scholarship-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: var(--shadow-md, 0 4px 6px rgba(0,0,0,0.08));
            border: 1.5px solid var(--border, #e2e8f0);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .scholarship-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.12);
        }

        .card-header {
            padding: 20px 22px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            color: white;
        }

        .scholarship-name {
            font-size: 18px;
            font-weight: 700;
        }

        .card-body {
            padding: 20px 22px;
        }

        .description {
            color: #475569;
            font-size: 13.5px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .requirements {
            background: #f8fafc;
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .requirement-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13px;
        }

        .requirement-row:last-child { margin-bottom: 0; }

        .requirement-label { color: #64748b; font-weight: 600; }
        .requirement-value { color: #1e293b; font-weight: 700; }

        .info-badge {
            padding: 11px 14px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 14px;
        }

        .info-badge-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
        }

        .info-badge-value {
            font-size: 20px;
            font-weight: 800;
        }

        .badge-slots  { background: #dcfce7; }
        .badge-slots  .info-badge-label { color: #166534; }
        .badge-slots  .info-badge-value { color: #166534; }

        .badge-amount { background: #dbeafe; }
        .badge-amount .info-badge-label { color: #1e40af; }
        .badge-amount .info-badge-value { color: #1e40af; }

        .badge-deadline { background: #fef3c7; }
        .badge-deadline .info-badge-label { color: #92400e; }
        .badge-deadline .info-badge-value { font-size: 15px; color: #78350f; }

        .apply-btn {
            display: block;
            text-align: center;
            background: #3b82f6;
            color: white;
            text-decoration: none;
            padding: 11px;
            border-radius: 9px;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.2s;
        }

        .apply-btn:hover { background: #2563eb; }

        .apply-btn--full {
            background: #94a3b8;
            cursor: not-allowed;
            font-weight: 600;
            font-size: 14px;
            color: white;
        }

        .apply-btn--full:hover { background: #94a3b8; }

        .no-data {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 14px;
            border: 1.5px solid var(--border, #e2e8f0);
            grid-column: 1 / -1;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .scholarships-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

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
            <a href="/SCHOLAR_DB/Student/Dashboard/dashboard.php">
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
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarships.php" class="active">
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
        <span class="topbar-title">Scholarships</span>
        <span class="topbar-greeting"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></span>
    </div>

    <div class="page-body">

        <div class="scholarships-grid">
            <?php if (empty($scholarships)): ?>
                <div class="no-data">
                    <p>No scholarships available at the moment.</p>
                    <p style="margin-top: 10px; font-size: 13px;">Please check back later.</p>
                </div>
            <?php else: ?>
                <?php foreach ($scholarships as $scholarship): ?>
                    <div class="scholarship-card">
                        <div class="card-header">
                            <div class="scholarship-name"><?= htmlspecialchars($scholarship['scholarship_name']) ?></div>
                        </div>
                        <div class="card-body">
                            <div class="description">
                                <?= htmlspecialchars($scholarship['description'] ?? 'No description available.') ?>
                            </div>

                            <div class="requirements">
                                <div class="requirement-row">
                                    <span class="requirement-label">Minimum GPA Required:</span>
                                    <span class="requirement-value"><?= number_format($scholarship['min_gpa'], 2) ?></span>
                                </div>
                                <div class="requirement-row">
                                    <span class="requirement-label">Maximum GPA Required:</span>
                                    <span class="requirement-value"><?= number_format($scholarship['max_gpa'], 2) ?></span>
                                </div>
                            </div>

                            <?php if (!empty($scholarship['slots_available'])): ?>
                            <div class="info-badge badge-slots">
                                <div class="info-badge-label">Available Slots</div>
                                <div class="info-badge-value"><?= $scholarship['slots_available'] ?> slots</div>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($scholarship['amount'])): ?>
                            <div class="info-badge badge-amount">
                                <div class="info-badge-label">Scholarship Amount</div>
                                <div class="info-badge-value">&#8369;<?= number_format($scholarship['amount'], 2) ?></div>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($scholarship['end_date'])): ?>
                            <div class="info-badge badge-deadline">
                                <div class="info-badge-label">Application Deadline</div>
                                <div class="info-badge-value"><?= date('F d, Y', strtotime($scholarship['end_date'])) ?></div>
                            </div>
                            <?php endif; ?>

                            <?php
                            $slots = $scholarship['slots_available'];
                            $slots_full = ($slots !== null && intval($slots) <= 0);
                            ?>
                            <?php if ($slots_full): ?>
                                <div class="apply-btn apply-btn--full" aria-disabled="true">
                                    No Slots Available
                                </div>
                            <?php else: ?>
                                <a href="/SCHOLAR_DB/Student/Scholarship/applicationForm.php?scholarship_id=<?= $scholarship['scholarship_id'] ?>" class="apply-btn">
                                    Apply Now &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div><!-- /.page-body -->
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


</body>
</html>