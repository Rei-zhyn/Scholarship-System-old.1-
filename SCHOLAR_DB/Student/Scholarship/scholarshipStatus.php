<?php
session_start();

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Auth/Student/loginForm.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

// Fetch student info
$stmt = $conn->prepare("SELECT s.*, c.course_name, c.course_code FROM students s 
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

// Fetch all applications with scholarship & admin info
$appStmt = $conn->prepare("
    SELECT 
        a.application_id,
        a.gpa_at_apply,
        a.year_level,
        a.academic_year,
        a.status,
        a.remarks,
        a.evaluated_at,
        a.supporting_docs,
        s.scholarship_name,
        s.description  AS scholarship_desc,
        s.min_gpa,
        s.max_gpa,
        adm.full_name  AS evaluated_by_name,
        (SELECT t.changed_at FROM application_tracking t
         WHERE t.application_id = a.application_id
         ORDER BY t.changed_at ASC LIMIT 1) AS submitted_at
    FROM applications a
    JOIN scholarships  s   ON a.scholarship_id = s.scholarship_id
    LEFT JOIN admins   adm ON a.evaluated_by   = adm.admin_id
    WHERE a.student_id = ?
    ORDER BY a.application_id DESC
");
$appStmt->bind_param("i", $_SESSION['student_id']);
$appStmt->execute();
$appResult = $appStmt->get_result();
$applications = [];
while ($row = $appResult->fetch_assoc()) {
    $applications[] = $row;
}
$appStmt->close();
$conn->close();

$initials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));

// Active mail — from GET param or first item
$activeId = isset($_GET['id']) ? (int)$_GET['id'] : ($applications[0]['application_id'] ?? null);
$activeMail = null;
foreach ($applications as $app) {
    if ($app['application_id'] === $activeId) { $activeMail = $app; break; }
}
if (!$activeMail && !empty($applications)) {
    $activeMail = $applications[0];
    $activeId   = $activeMail['application_id'];
}

// Helpers
function statusLabel($s) {
    return match($s) {
        'approved'  => 'Approved',
        'rejected'  => 'Rejected',
        'withdrawn' => 'Withdrawn',
        default     => 'Pending Review',
    };
}
function statusClass($s) {
    return match($s) {
        'approved'  => 'tag-approved',
        'rejected'  => 'tag-rejected',
        'withdrawn' => 'tag-withdrawn',
        default     => 'tag-pending',
    };
}
function statusDot($s) {
    return match($s) {
        'approved'  => 'dot-approved',
        'rejected'  => 'dot-rejected',
        'withdrawn' => 'dot-withdrawn',
        default     => 'dot-pending',
    };
}
function chipClass($s) {
    return match($s) {
        'approved'  => 'chip-approved',
        'rejected'  => 'chip-rejected',
        'withdrawn' => 'chip-withdrawn',
        default     => 'chip-pending',
    };
}
function avatarClass($s) {
    return match($s) {
        'approved'  => 'av-approved',
        'rejected'  => 'av-rejected',
        'withdrawn' => 'av-withdrawn',
        default     => 'av-pending',
    };
}
function noticeClass($s) {
    return match($s) {
        'approved'  => 'nb-approved',
        'rejected'  => 'nb-rejected',
        'withdrawn' => 'nb-withdrawn',
        default     => 'nb-pending',
    };
}
function remarksClass($s) {
    return match($s) {
        'approved'  => 'rc-approved',
        'rejected'  => 'rc-rejected',
        'withdrawn' => 'rc-withdrawn',
        default     => 'rc-pending',
    };
}
function statusIcon($s) {
    return match($s) {
        'approved'  => '<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>',
        'rejected'  => '<svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>',
        'withdrawn' => '<svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>',
        default     => '<svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>',
    };
}
function formatDate($d) {
    if (!$d) return '—';
    $ts = strtotime($d);
    if (date('Y-m-d') === date('Y-m-d', $ts)) return 'Today, ' . date('g:i A', $ts);
    if (date('Y') === date('Y', $ts)) return date('M d', $ts);
    return date('M d, Y', $ts);
}
function formatDateFull($d) {
    return $d ? date('F d, Y \a\t g:i A', strtotime($d)) : '—';
}
$yrLabels = [1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholar Status — <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link rel="stylesheet" href="/SCHOLAR_DB/Student/studentInfo.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    .inbox-wrap {
        display: grid;
        grid-template-columns: 300px 1fr;
        background: #fff;
        border-radius: 14px;
        border: 1.5px solid var(--border);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        height: calc(100vh - 130px);
        min-height: 500px;
    }

    /* ── LEFT PANE ── */
    .mail-list-pane {
        border-right: 1.5px solid var(--border);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .mail-list-header {
        padding: 16px 18px 13px;
        border-bottom: 1px solid var(--border);
        background: var(--gray-bg);
        flex-shrink: 0;
    }

    .mail-list-header h2 {
        font-family: 'Merriweather', serif;
        font-size: 13.5px;
        font-weight: 900;
        color: var(--navy);
        margin-bottom: 1px;
    }

    .mail-list-header p {
        font-size: 11px;
        color: var(--text-muted);
    }

    .mail-items {
        flex: 1;
        overflow-y: auto;
    }

    .mail-item {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        border-bottom: 1px solid #f0f3f8;
        cursor: pointer;
        transition: background 0.15s;
        text-decoration: none;
        color: inherit;
        position: relative;
    }

    .mail-item:hover { background: #f8fafc; }

    .mail-item.active {
        background: var(--blue-pale);
        border-left: 3px solid var(--blue);
    }

    .mail-item.active .mail-item-title { color: var(--blue); }

    .mail-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 5px;
    }

    .dot-pending   { background: #f59e0b; }
    .dot-approved  { background: #16a34a; }
    .dot-rejected  { background: #dc2626; }
    .dot-withdrawn { background: #94a3b8; }

    .mail-item-body { flex: 1; min-width: 0; }

    .mail-item-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2px;
        gap: 6px;
    }

    .mail-item-title {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--text-dark);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mail-item-date {
        font-size: 10.5px;
        color: var(--text-muted);
        flex-shrink: 0;
    }

    .mail-item-sub {
        font-size: 11.5px;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        margin-bottom: 5px;
    }

    .mail-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        padding: 2px 8px;
        border-radius: 20px;
        text-transform: uppercase;
    }

    .tag-pending   { background: #fef3c7; color: #92400e; }
    .tag-approved  { background: #dcfce7; color: #15803d; }
    .tag-rejected  { background: #fee2e2; color: #b91c1c; }
    .tag-withdrawn { background: #f1f5f9; color: #475569; }

    .mail-empty-list {
        padding: 40px 18px;
        text-align: center;
        color: var(--text-muted);
        font-size: 12.5px;
    }

    /* ── RIGHT PANE ── */
    .mail-detail-pane {
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        height: 100%;
    }

    .mail-detail-empty {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: var(--text-muted);
    }

    .mail-detail-empty svg { width: 48px; height: 48px; fill: #cbd5e1; }
    .mail-detail-empty p   { font-size: 13.5px; }

    /* Mail header */
    .mail-header-bar {
        padding: 22px 28px 16px;
        border-bottom: 1px solid var(--border);
        background: #fff;
        flex-shrink: 0;
    }

    .mail-subject-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .mail-subject {
        font-family: 'Merriweather', serif;
        font-size: 16px;
        font-weight: 900;
        color: var(--navy);
        line-height: 1.3;
    }

    .mail-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
        flex-shrink: 0;
    }

    .mail-status-chip svg { width: 13px; height: 13px; fill: currentColor; }

    .chip-pending   { background: #fef3c7; color: #92400e; border: 1.5px solid #fde68a; }
    .chip-approved  { background: #dcfce7; color: #15803d; border: 1.5px solid #86efac; }
    .chip-rejected  { background: #fee2e2; color: #b91c1c; border: 1.5px solid #fca5a5; }
    .chip-withdrawn { background: #f1f5f9; color: #475569; border: 1.5px solid #e2e8f0; }

    .mail-meta-row {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .sender-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        background: var(--navy);
        display: flex; align-items: center; justify-content: center;
        font-family: 'Merriweather', serif;
        font-size: 12px;
        font-weight: 900;
        color: #fff;
        flex-shrink: 0;
    }

    .av-approved  { background: #16a34a; }
    .av-rejected  { background: #dc2626; }
    .av-pending   { background: #d97706; }
    .av-withdrawn { background: #64748b; }

    .sender-info  { flex: 1; }
    .sender-name  { font-size: 12.5px; font-weight: 700; color: var(--text-dark); }
    .sender-detail{ font-size: 11px; color: var(--text-muted); margin-top: 1px; }
    .mail-date-stamp { font-size: 11.5px; color: var(--text-muted); white-space: nowrap; }

    /* Mail body */
    .mail-body { padding: 24px 28px; flex: 1; }

    /* Notice banner */
    .notice-banner {
        border-radius: 11px;
        padding: 18px 22px;
        margin-bottom: 22px;
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .nb-pending   { background: #fffbeb; border: 1.5px solid #fde68a; }
    .nb-approved  { background: #f0fdf4; border: 1.5px solid #86efac; }
    .nb-rejected  { background: #fef2f2; border: 1.5px solid #fca5a5; }
    .nb-withdrawn { background: #f8fafc; border: 1.5px solid #e2e8f0; }

    .notice-icon {
        width: 40px; height: 40px;
        border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .notice-icon svg { width: 22px; height: 22px; }

    .nb-pending   .notice-icon { background: #fef3c7; }
    .nb-pending   .notice-icon svg { fill: #d97706; }
    .nb-approved  .notice-icon { background: #dcfce7; }
    .nb-approved  .notice-icon svg { fill: #16a34a; }
    .nb-rejected  .notice-icon { background: #fee2e2; }
    .nb-rejected  .notice-icon svg { fill: #dc2626; }
    .nb-withdrawn .notice-icon { background: #f1f5f9; }
    .nb-withdrawn .notice-icon svg { fill: #64748b; }

    .notice-text-title {
        font-size: 13.5px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .nb-pending   .notice-text-title { color: #92400e; }
    .nb-approved  .notice-text-title { color: #15803d; }
    .nb-rejected  .notice-text-title { color: #991b1b; }
    .nb-withdrawn .notice-text-title { color: #475569; }

    .notice-text-body {
        font-size: 13px;
        line-height: 1.7;
        color: var(--text-dark);
    }

    .mail-divider { height: 1px; background: var(--border); margin: 20px 0; }

    /* Detail table */
    .detail-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .detail-table tr { border-bottom: 1px solid #f0f3f8; }
    .detail-table tr:last-child { border-bottom: none; }
    .detail-table td { padding: 10px 0; vertical-align: top; }

    .detail-table td:first-child {
        width: 200px;
        color: var(--text-muted);
        font-weight: 700;
        font-size: 12px;
        padding-right: 14px;
    }

    .detail-table td:last-child { color: var(--text-dark); font-weight: 600; }

    /* Remarks */
    .remarks-callout {
        border-radius: 9px;
        border-left: 4px solid var(--blue);
        padding: 14px 18px;
        margin-top: 20px;
        background: #f8fafc;
    }

    .rc-approved  { border-color: #16a34a; background: #f0fdf4; }
    .rc-rejected  { border-color: #dc2626; background: #fef2f2; }
    .rc-pending   { border-color: #f59e0b; background: #fffbeb; }
    .rc-withdrawn { border-color: #94a3b8; }

    .remarks-callout-label {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: var(--text-muted);
        margin-bottom: 5px;
    }

    .remarks-callout-text { font-size: 13px; color: var(--text-dark); line-height: 1.7; }

    /* Sign-off */
    .mail-sign {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--border);
        font-size: 12.5px;
        color: var(--text-muted);
        line-height: 1.8;
    }

    .mail-sign strong { color: var(--navy); }

    @media (max-width: 860px) {
        .inbox-wrap { grid-template-columns: 1fr; height: auto; }
        .mail-list-pane { border-right: none; border-bottom: 1.5px solid var(--border); max-height: 280px; }
        .mail-detail-pane { height: auto; }
    }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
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
                <svg class="nav-item-icon" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                Home
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Profile/studentInfo.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                Student Information
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarships.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                Scholarship
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarshipStatus.php" class="active">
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

<!-- ===== MAIN ===== -->
<main class="main-content">

    <div class="topbar">
        <span class="topbar-title">Scholar Status</span>
        <span class="topbar-greeting"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></span>
    </div>

    <div class="page-body">
        <div class="inbox-wrap">

            <!-- ══ LEFT: MAIL LIST ══ -->
            <div class="mail-list-pane">
                <div class="mail-list-header">
                    <h2>Status</h2>
                    <p><?= count($applications) ?> application<?= count($applications) !== 1 ? 's' : '' ?></p>
                </div>

                <div class="mail-items">
                    <?php if (empty($applications)): ?>
                        <div class="mail-empty-list">No applications found.</div>
                    <?php else: ?>
                        <?php foreach ($applications as $app): ?>
                        <a href="scholarshipStatus.php?id=<?= $app['application_id'] ?>"
                           class="mail-item <?= ($app['application_id'] === $activeId) ? 'active' : '' ?>">
                            <span class="mail-dot <?= statusDot($app['status']) ?>"></span>
                            <div class="mail-item-body">
                                <div class="mail-item-top">
                                    <span class="mail-item-title"><?= htmlspecialchars($app['scholarship_name']) ?></span>
                                    <span class="mail-item-date"><?= formatDate($app['submitted_at']) ?></span>
                                </div>
                                <div class="mail-item-sub">
                                    A.Y. <?= htmlspecialchars($app['academic_year']) ?> &middot; GPA: <?= htmlspecialchars($app['gpa_at_apply'] ?? '—') ?>
                                </div>
                                <span class="mail-tag <?= statusClass($app['status']) ?>"><?= statusLabel($app['status']) ?></span>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <!-- /.mail-list-pane -->

            <!-- ══ RIGHT: MAIL DETAIL ══ -->
            <div class="mail-detail-pane">

                <?php if (!$activeMail): ?>
                    <div class="mail-detail-empty">
                        <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <p>Select an application to view its status.</p>
                    </div>

                <?php else:
                    $s = $activeMail['status'];
                    $fn      = htmlspecialchars($student['first_name']);
                    $schName = htmlspecialchars($activeMail['scholarship_name']);

                    $noticeTitle = match($s) {
                        'approved'  => 'Congratulations! Your Application Has Been Approved',
                        'rejected'  => 'Your Application Was Not Approved This Time',
                        'withdrawn' => 'Your Application Has Been Withdrawn',
                        default     => 'Your Application Is Currently Under Review',
                    };

                    $noticeBody = match($s) {
                        'approved'  => "Dear {$fn},<br><br>We are pleased to inform you that your application for the <strong>{$schName}</strong> scholarship has been <strong>approved</strong>. Your submitted GPA has been verified and you have met all eligibility requirements. Please proceed to the scholarship office to complete any remaining requirements and to claim your grant.",
                        'rejected'  => "Dear {$fn},<br><br>After careful evaluation by our scholarship committee, we regret to inform you that your application for the <strong>{$schName}</strong> scholarship has <strong>not been approved</strong> for this academic year. Please review the evaluator's remarks below for further details. We encourage you to continue striving for academic excellence and to apply again in the next academic period.",
                        'withdrawn' => "Dear {$fn},<br><br>Your application for the <strong>{$schName}</strong> scholarship has been marked as <strong>withdrawn</strong>. If you did not initiate this withdrawal or believe this is an error, please contact the scholarship office as soon as possible for assistance.",
                        default     => "Dear {$fn},<br><br>Thank you for submitting your application for the <strong>{$schName}</strong> scholarship. Your application is currently <strong>under review</strong> by our scholarship committee. Our team is carefully evaluating all submitted applications. You will receive a notification here once a decision has been made. Please allow a few business days for processing.",
                    };
                ?>

                <!-- Header -->
                <div class="mail-header-bar">
                    <div class="mail-subject-row">
                        <div class="mail-subject">
                            Re: <?= htmlspecialchars($activeMail['scholarship_name']) ?> &mdash; Application #<?= $activeMail['application_id'] ?>
                        </div>
                        <div class="mail-status-chip <?= chipClass($s) ?>">
                            <?= statusIcon($s) ?>
                            <?= statusLabel($s) ?>
                        </div>
                    </div>

                    <div class="mail-meta-row">
                        <div class="sender-avatar <?= avatarClass($s) ?>">TS</div>
                        <div class="sender-info">
                            <div class="sender-name">Top Scholar Scholarship Office</div>
                            <div class="sender-detail">scholarships@topscholar.edu &rarr; <?= htmlspecialchars($student['email']) ?></div>
                        </div>
                        <div class="mail-date-stamp">
                            <?= formatDateFull($activeMail['evaluated_at'] ?? $activeMail['submitted_at']) ?>
                        </div>
                    </div>
                </div>

                <!-- Body -->
                <div class="mail-body">

                    <!-- Notice banner -->
                    <div class="notice-banner <?= noticeClass($s) ?>">
                        <div class="notice-icon"><?= statusIcon($s) ?></div>
                        <div>
                            <div class="notice-text-title"><?= $noticeTitle ?></div>
                            <div class="notice-text-body"><?= $noticeBody ?></div>
                        </div>
                    </div>

                    <div class="mail-divider"></div>

                    <!-- Details table -->
                    <table class="detail-table">
                        <tr>
                            <td>Scholarship</td>
                            <td><?= htmlspecialchars($activeMail['scholarship_name']) ?></td>
                        </tr>
                        <tr>
                            <td>Description</td>
                            <td><?= htmlspecialchars($activeMail['scholarship_desc'] ?? '—') ?></td>
                        </tr>
                        <tr>
                            <td>Academic Year</td>
                            <td><?= htmlspecialchars($activeMail['academic_year']) ?></td>
                        </tr>
                        <tr>
                            <td>Year Level</td>
                            <td><?= isset($activeMail['year_level']) ? htmlspecialchars($yrLabels[$activeMail['year_level']] ?? $activeMail['year_level']) : '—' ?></td>
                        </tr>
                        <tr>
                            <td>GPA Submitted</td>
                            <td><strong><?= htmlspecialchars($activeMail['gpa_at_apply'] ?? '—') ?></strong></td>
                        </tr>
                        <tr>
                            <td>Required GPA Range</td>
                            <td><?= htmlspecialchars($activeMail['min_gpa'] . ' – ' . $activeMail['max_gpa']) ?></td>
                        </tr>
                        <tr>
                            <td>Date Submitted</td>
                            <td><?= formatDateFull($activeMail['submitted_at']) ?></td>
                        </tr>
                        <?php if ($activeMail['evaluated_at']): ?>
                        <tr>
                            <td>Date Reviewed</td>
                            <td><?= formatDateFull($activeMail['evaluated_at']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($activeMail['evaluated_by_name']): ?>
                        <tr>
                            <td>Reviewed By</td>
                            <td><?= htmlspecialchars($activeMail['evaluated_by_name']) ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <td>Status</td>
                            <td><span class="mail-tag <?= statusClass($s) ?>"><?= statusLabel($s) ?></span></td>
                        </tr>
                    </table>

                    <!-- Remarks -->
                    <?php if (!empty($activeMail['remarks'])): ?>
                    <div class="remarks-callout <?= remarksClass($s) ?>">
                        <div class="remarks-callout-label">Evaluator's Remarks</div>
                        <div class="remarks-callout-text"><?= htmlspecialchars($activeMail['remarks']) ?></div>
                    </div>
                    <?php endif; ?>

                    <!-- Sign-off -->
                    <div class="mail-sign">
                        Regards,<br>
                        <strong>Top Scholar Scholarship Committee</strong><br>
                        Office of Student Affairs &amp; Scholarships<br>
                        scholarships@topscholar.edu
                    </div>

                </div><!-- /.mail-body -->
                <?php endif; ?>

            </div><!-- /.mail-detail-pane -->
        </div><!-- /.inbox-wrap -->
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