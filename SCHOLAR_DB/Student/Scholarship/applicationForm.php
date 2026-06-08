<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Home/index.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

$scholarship_id = isset($_GET['scholarship_id']) ? intval($_GET['scholarship_id']) : 0;
$message = '';
$message_type = '';


$studentStmt = $conn->prepare("SELECT s.*, c.course_name, c.course_code FROM students s 
                                LEFT JOIN courses c ON s.course_id = c.course_id 
                                WHERE s.student_id = ?");
$studentStmt->bind_param("i", $_SESSION['student_id']);
$studentStmt->execute();
$studentResult = $studentStmt->get_result();
$student = $studentResult->fetch_assoc();
$studentStmt->close();


$scholarStmt = $conn->prepare("SELECT * FROM scholarships WHERE scholarship_id = ?");
$scholarStmt->bind_param("i", $scholarship_id);
$scholarStmt->execute();
$scholarResult = $scholarStmt->get_result();

if ($scholarResult->num_rows == 0) {
    die("Scholarship not found.");
}

$scholarship = $scholarResult->fetch_assoc();
$scholarStmt->close();

// ── Slots guard: block access to the form when slots are already exhausted ──
$slots_exhausted = (
    $scholarship['slots_available'] !== null &&
    intval($scholarship['slots_available']) <= 0
);


$checkStmt = $conn->prepare("SELECT application_id, status FROM applications WHERE student_id = ? AND scholarship_id = ?");
$checkStmt->bind_param("ii", $_SESSION['student_id'], $scholarship_id);
$checkStmt->execute();
$checkResult = $checkStmt->get_result();
$already_applied = $checkResult->num_rows > 0;
$existing_application = $checkResult->fetch_assoc();
$checkStmt->close();

$student_gpa = floatval($student['gpa']);
$min_gpa     = floatval($scholarship['min_gpa']);
$max_gpa     = floatval($scholarship['max_gpa']);

$is_eligible = ($student_gpa <= $min_gpa && $student_gpa >= $max_gpa);

$eligibility_message = '';
$eligibility_class   = '';

if ($is_eligible) {
    $eligibility_message = "&#x2705; You are ELIGIBLE for this scholarship! Your GPA of "
        . number_format($student_gpa, 2)
        . " meets the requirement of "
        . number_format($max_gpa, 2) . " – " . number_format($min_gpa, 2) . ".";
    $eligibility_class = 'eligible';
} else {
    if ($student_gpa > $min_gpa) {
        $eligibility_message = "&#x274C; You are NOT ELIGIBLE. Your GPA of "
            . number_format($student_gpa, 2)
            . " does not meet the minimum grade requirement of "
            . number_format($min_gpa, 2) . ".";
    } else {
        $eligibility_message = "&#x274C; You are NOT ELIGIBLE. Your GPA of "
            . number_format($student_gpa, 2)
            . " exceeds the maximum grade allowed of "
            . number_format($max_gpa, 2) . ".";
    }
    $eligibility_class = 'not-eligible';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_application'])) {
    if ($already_applied) {
        $message = "You have already applied for this scholarship.";
        $message_type = 'error';
    } elseif (!$is_eligible) {
        $message = "You are not eligible for this scholarship. Cannot submit application.";
        $message_type = 'error';
    } elseif ($slots_exhausted) {
        $message = "Sorry, all available slots for this scholarship have been filled.";
        $message_type = 'error';
    } else {
        $gpa_at_apply    = floatval($student['gpa']);
        $year_level      = intval($student['year_level']);
        $academic_year   = date('Y') . '-' . (date('Y') + 1);
        $status          = 'pending';
        $is_eligible_flag = 1;

        // ── Handle file upload before opening the transaction ──────────────
        $supporting_docs = '';
        if (isset($_FILES['supporting_docs']) && $_FILES['supporting_docs']['error'] == 0) {
            $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/Student/Scholarship/uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_name   = time() . '_' . $_SESSION['student_id'] . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $_FILES['supporting_docs']['name']);
            $target_file = $upload_dir . basename($file_name);
            $file_type   = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_types = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];

            if (in_array($file_type, $allowed_types)) {
                if (move_uploaded_file($_FILES['supporting_docs']['tmp_name'], $target_file)) {
                    $supporting_docs = $target_file;
                }
            }
        }

        $conn->begin_transaction();
        $transaction_ok = false;

        try {
            //Re-check for a duplicate application
            $dupStmt = $conn->prepare(
                "SELECT application_id FROM applications
                 WHERE student_id = ? AND scholarship_id = ?
                 FOR UPDATE"
            );
            $dupStmt->bind_param("ii", $_SESSION['student_id'], $scholarship_id);
            $dupStmt->execute();
            $dupStmt->store_result();
            if ($dupStmt->num_rows > 0) {
                $dupStmt->close();
                throw new Exception("duplicate");
            }
            $dupStmt->close();

            //Lock the scholarship row and verify slots are still available
            $slotStmt = $conn->prepare(
                "SELECT slots_available FROM scholarships
                 WHERE scholarship_id = ?
                 FOR UPDATE"
            );
            $slotStmt->bind_param("i", $scholarship_id);
            $slotStmt->execute();
            $slotResult = $slotStmt->get_result();
            $slotRow    = $slotResult->fetch_assoc();
            $slotStmt->close();

            if ($slotRow['slots_available'] !== null && intval($slotRow['slots_available']) <= 0) {
                throw new Exception("no_slots");
            }

            //Insert the application.
            $insertStmt = $conn->prepare(
                "INSERT INTO applications
                     (student_id, scholarship_id, gpa_at_apply, year_level,
                      academic_year, supporting_docs, is_eligible, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $insertStmt->bind_param(
                "iiidssis",
                $_SESSION['student_id'], $scholarship_id,
                $gpa_at_apply, $year_level, $academic_year,
                $supporting_docs, $is_eligible_flag, $status
            );
            if (!$insertStmt->execute()) {
                throw new Exception("insert_failed: " . $insertStmt->error);
            }
            $application_id = $insertStmt->insert_id;
            $insertStmt->close();

            //Decrement slots_available when slots are tracked
            if ($slotRow['slots_available'] !== null) {
                $decrStmt = $conn->prepare(
                    "UPDATE scholarships
                     SET slots_available = slots_available - 1
                     WHERE scholarship_id = ?
                       AND slots_available > 0"
                );
                $decrStmt->bind_param("i", $scholarship_id);
                if (!$decrStmt->execute() || $decrStmt->affected_rows === 0) {
                    $decrStmt->close();
                    throw new Exception("no_slots");
                }
                $decrStmt->close();
            }

            $trackStmt = $conn->prepare(
                "INSERT INTO application_tracking
                     (application_id, updated_by, old_status, new_status, changed_at)
                 VALUES (?, NULL, NULL, 'pending', NOW())"
            );
            $trackStmt->bind_param("i", $application_id);
            if (!$trackStmt->execute()) {
                error_log("Tracking insert failed: " . $trackStmt->error);
            }
            $trackStmt->close();

            $conn->commit();
            $transaction_ok = true;

        } catch (Exception $e) {
            $conn->rollback();

            if ($supporting_docs && file_exists($supporting_docs)) {
                unlink($supporting_docs);
            }

            switch ($e->getMessage()) {
                case 'duplicate':
                    $message = "You have already applied for this scholarship.";
                    break;
                case 'no_slots':
                    $message = "Sorry, all available slots for this scholarship have been filled.";
                    break;
                default:
                    error_log("Application submission error: " . $e->getMessage());
                    $message = "An error occurred while submitting your application. Please try again.";
            }
            $message_type = 'error';
        }

        if ($transaction_ok) {
            $message      = "Application submitted successfully! Your application status is: PENDING REVIEW.";
            $message_type = 'success';

            // Re-fetch the updated scholarship so the card in scholarships.php
            // reflects the new slot count on the very next page load.
            $scholarship['slots_available'] = ($slotRow['slots_available'] !== null)
                ? max(0, intval($slotRow['slots_available']) - 1)
                : null;

            $already_applied     = true;
            $existing_application = ['application_id' => $application_id, 'status' => 'pending'];

            $redirect = true;
        }
    }
}

$conn->close();
$initials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));

// Status display map
$status_label_map = [
    'pending'  => ['label' => 'Pending Review', 'class' => 'status-pending'],
    'approved' => ['label' => 'Approved',        'class' => 'status-approved'],
    'rejected' => ['label' => 'Rejected',        'class' => 'status-rejected'],
];
$app_status      = $existing_application['status'] ?? 'pending';
$app_status_info = $status_label_map[$app_status] ?? ['label' => ucfirst($app_status), 'class' => 'status-pending'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for <?= htmlspecialchars($scholarship['scholarship_name']) ?> - Top Scholar</title>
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
        .form-container {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow-sm);
            max-width: 820px;
            margin: 0 auto;
        }

        .form-header {
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border);
        }

        .form-header h1 {
            font-family: 'Merriweather', serif;
            font-size: 21px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .form-header p { color: var(--text-muted); font-size: 13.5px; }

        /* ── Already-applied banner ── */
        .applied-banner {
            display: flex;
            align-items: center;
            gap: 16px;
            background: var(--blue-pale);
            border: 1.5px solid var(--blue-light);
            border-radius: 12px;
            padding: 18px 22px;
            margin-bottom: 28px;
        }

        .applied-banner-icon {
            width: 46px; height: 46px;
            border-radius: 50%;
            background: var(--blue);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .applied-banner-icon svg { width: 24px; height: 24px; fill: white; }

        .applied-banner-body { flex: 1; }

        .applied-banner-title {
            font-family: 'Merriweather', serif;
            font-size: 13.5px;
            font-weight: 900;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .applied-banner-sub { font-size: 13px; color: var(--text-muted); }

        .applied-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        /* ── Status badge ── */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .status-badge::before {
            content: '';
            width: 7px; height: 7px;
            border-radius: 50%;
            background: currentColor;
            opacity: 0.75;
        }

        .status-pending  { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
        .status-approved { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .status-rejected { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

        .btn-check-status {
            background: var(--blue);
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            font-family: 'Lato', sans-serif;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-check-status:hover { background: var(--navy); transform: translateY(-1px); }
        .btn-check-status svg   { width: 14px; height: 14px; fill: white; }

        /* ── Eligibility box ── */
        .eligibility-box {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            font-weight: 600;
        }

        .eligibility-box.eligible     { background: #dcfce7; border: 1px solid #86efac; color: #166534; }
        .eligibility-box.not-eligible { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }

        /* ── Form fields ── */
        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 700;
            font-size: 13px;
            color: var(--text-dark);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-family: 'Lato', sans-serif;
            background: #fafbfd;
            color: var(--text-dark);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37,99,168,0.12);
        }

        .form-group input[readonly],
        .form-group textarea[readonly] {
            background: var(--gray-bg);
            cursor: not-allowed;
            color: var(--text-muted);
        }

        .form-row   { display: grid; grid-template-columns: 1fr 1fr;     gap: 20px; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }

        /* ── Messages ── */
        .message {
            padding: 13px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
            border-left: 4px solid;
        }

        .message.success { background: #dcfce7; border-color: #16a34a; color: #166534; }
        .message.error   { background: #fee2e2; border-color: #dc2626; color: #991b1b; }

        .redirect-message {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }

        /* ── Submit button ── */
        .btn-submit {
            background: linear-gradient(135deg, var(--navy), var(--blue));
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Lato', sans-serif;
            cursor: pointer;
            width: 100%;
            transition: var(--transition);
            letter-spacing: 0.3px;
            margin-top: 6px;
        }

        .btn-submit:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(26,58,92,0.3); }
        .btn-submit:disabled             { background: #94a3b8; cursor: not-allowed; }

        .file-hint { font-size: 12px; color: var(--text-muted); margin-top: 5px; }

        /* ── Section titles ── */
        .section-title {
            font-family: 'Merriweather', serif;
            font-size: 11.5px;
            font-weight: 900;
            color: var(--navy);
            margin: 26px 0 14px;
            padding-bottom: 8px;
            border-bottom: 2px solid var(--border);
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .section-title:first-of-type { margin-top: 0; }

        /* ── Dimmed read-only form when already applied ── */
        .form-dimmed {
            opacity: 0.5;
            pointer-events: none;
            user-select: none;
        }

        @media (max-width: 768px) {
            .form-row, .form-row-3         { grid-template-columns: 1fr; }
            .applied-banner                { flex-direction: column; align-items: flex-start; gap: 12px; }
            .applied-banner-actions        { flex-direction: row; width: 100%; }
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
<!-- ===== END SIDEBAR ===== -->

<main class="main-content">
    <div class="topbar">
        <span class="topbar-title">Apply for Scholarship</span>
        <span class="topbar-greeting">Welcome, <?= htmlspecialchars($student['first_name']) ?>!</span>
    </div>

    <div class="page-body">
    <div class="form-container">

        <div class="form-header">
            <h1><?= htmlspecialchars($scholarship['scholarship_name']) ?></h1>
            <p>Complete the form below to submit your application</p>
        </div>

        <?php if (isset($redirect) && $redirect): ?>
            <div class="redirect-message">
                Application submitted successfully! Your application status is: <strong>PENDING REVIEW</strong><br>
                Redirecting to your applications page&hellip;
            </div>
            <meta http-equiv="refresh" content="3;url=/SCHOLAR_DB/Student/Scholarship/scholarshipStatus.php">
        <?php elseif ($message): ?>
            <div class="message <?= $message_type ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($already_applied && !isset($redirect)): ?>
            <!-- ── Already-applied banner ── -->
            <div class="applied-banner">
                <div class="applied-banner-icon">
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
                    </svg>
                </div>
                <div class="applied-banner-body">
                    <div class="applied-banner-title">You've already applied for this scholarship</div>
                    <div class="applied-banner-sub">Your application was submitted and is currently being reviewed by the scholarship committee.</div>
                </div>
                <div class="applied-banner-actions">
                    <span class="status-badge <?= $app_status_info['class'] ?>">
                        <?= htmlspecialchars($app_status_info['label']) ?>
                    </span>
                    <a href="/SCHOLAR_DB/Student/Scholarship/scholarshipStatus.php" class="btn-check-status">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14l-4-4 1.41-1.41L12 14.17l6.59-6.58L20 9l-8 8z"/>
                        </svg>
                        Check Status
                    </a>
                </div>
            </div>

            <!-- Form shown dimmed as a read-only reference -->
            <div class="form-dimmed">
        <?php else: ?>
            <div class="eligibility-box <?= $eligibility_class ?>">
                <?= $eligibility_message ?>
            </div>
        <?php endif; ?>

        <?php if (!isset($redirect)): ?>
        <form method="POST" action="" enctype="multipart/form-data">

            <div class="section-title">&#x1F4CB; Student Information</div>
            <div class="form-row-3">
                <div class="form-group">
                    <label>Student ID</label>
                    <input type="text" value="<?= htmlspecialchars($student['student_id']) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" value="<?= htmlspecialchars($student['first_name']) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" value="<?= htmlspecialchars($student['last_name']) ?>" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="text" value="<?= htmlspecialchars($student['email']) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Contact Number</label>
                    <input type="text" value="<?= htmlspecialchars($student['contact_no'] ?? 'Not provided') ?>" readonly>
                </div>
            </div>

            <div class="section-title">&#x1F393; Academic Information</div>
            <div class="form-row">
                <div class="form-group">
                    <label>Course/Program</label>
                    <input type="text" value="<?= htmlspecialchars($student['course_name'] ?? 'Not Assigned') ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Course Code</label>
                    <input type="text" value="<?= htmlspecialchars($student['course_code'] ?? '') ?>" readonly>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Year Level</label>
                    <input type="text" value="<?= $student['year_level'] ?> Year" readonly>
                </div>
                <div class="form-group">
                    <label>Current GPA</label>
                    <input type="text" value="<?= number_format($student['gpa'], 2) ?>" readonly>
                </div>
            </div>

            <div class="form-group">
                <label>Academic Year</label>
                <input type="text" value="<?= date('Y') . '-' . (date('Y') + 1) ?>" readonly>
            </div>

            <div class="section-title">&#x1F3C6; Scholarship Information</div>
            <div class="form-group">
                <label>Scholarship Name</label>
                <input type="text" value="<?= htmlspecialchars($scholarship['scholarship_name']) ?>" readonly>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Best GPA Required (Highest Grade)</label>
                    <input type="text" value="<?= number_format($scholarship['min_gpa'], 2) ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Minimum Passing GPA (Lowest Grade)</label>
                    <input type="text" value="<?= number_format($scholarship['max_gpa'], 2) ?>" readonly>
                </div>
            </div>

            <?php if (!empty($scholarship['amount'])): ?>
            <div class="form-group">
                <label>Scholarship Amount</label>
                <input type="text" value="&#x20B1;<?= number_format($scholarship['amount'], 2) ?>" readonly>
            </div>
            <?php endif; ?>

            <?php if (!empty($scholarship['description'])): ?>
            <div class="form-group">
                <label>Scholarship Description</label>
                <textarea rows="3" readonly><?= htmlspecialchars($scholarship['description']) ?></textarea>
            </div>
            <?php endif; ?>

            <?php if (!$already_applied): ?>
            <!-- Documents Section -->
            <div class="section-title">&#x1F4CE; Supporting Documents</div>
            <div class="form-group">
                <label>Upload Supporting Documents</label>
                <input type="file" name="supporting_docs" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                <div class="file-hint">Accepted formats: PDF, DOC, DOCX, JPG, PNG.</div>
            </div>

            <button type="submit" name="submit_application" class="btn-submit" <?= (!$is_eligible || $slots_exhausted) ? 'disabled' : '' ?>>
                <?php
                if (!$is_eligible)        echo 'Not Eligible to Apply';
                elseif ($slots_exhausted) echo 'No Slots Available';
                else                      echo 'Submit Application';
                ?>
            </button>
            <?php endif; ?>

        </form>

        <?php if ($already_applied): ?>
            </div><!-- /.form-dimmed -->
        <?php endif; ?>

        <?php endif; ?>

    </div><!-- /.form-container -->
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
</div>


</body>
</html>