<?php
session_start();
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: /SCHOLAR_DB/Auth/Student/loginForm.php');
    exit;
}

require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

$courses_query = "SELECT course_id, course_code, course_name FROM courses ORDER BY course_name";
$courses_result = $conn->query($courses_query);
$courses = [];
while ($row = $courses_result->fetch_assoc()) {
    $courses[] = $row;
}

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
$conn->close();

$initials = strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1));

function yearLabel($y) {
    $labels = [1 => '1st Year', 2 => '2nd Year', 3 => '3rd Year', 4 => '4th Year'];
    return $labels[$y] ?? $y;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info — <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
    <link rel="stylesheet" href="/SCHOLAR_DB/Home/style.css">
    <link rel="stylesheet" href="/SCHOLAR_DB/Student/studentInfo.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <a href="/SCHOLAR_DB/Student/Dashboard/dashboard.php">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                </svg>
                Home
            </a>
        </li>
        <li>
            <a href="/SCHOLAR_DB/Student/Profile/studentInfo.php" class="active">
                <svg class="nav-item-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                </svg>
                Student Information
            </a>
        </li>
        <li>
            <!-- pa edit na langg -->
            <a href="/SCHOLAR_DB/Student/Scholarship/scholarships.php">
                <!-- Clipboard icon -->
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
        <span class="topbar-title">Student Information</span>
        <span class="topbar-greeting"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></span>
    </div>

    <div class="page-body">

        <div id="messageBox" class="message"></div>

        <div class="info-page-grid">

            <!-- ===== LEFT: Profile Summary Card ===== -->
            <div class="profile-card">
                <div class="profile-card-header">
                    <div class="profile-avatar-lg"><?= htmlspecialchars($initials) ?></div>
                    <div class="profile-card-name"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></div>
                    <div class="profile-card-no"><?= htmlspecialchars($student['student_no']) ?></div>
                </div>
                <div class="profile-card-body">
                    <div class="profile-stat">
                        <span class="profile-stat-label">Course</span>
                        <span class="profile-stat-value"><?= htmlspecialchars($student['course_code'] ?? '—') ?></span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-label">Year Level</span>
                        <span class="profile-stat-value"><?= htmlspecialchars(yearLabel($student['year_level'])) ?></span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-label">GPA</span>
                        <span class="profile-stat-value">
                            <?php if ($student['gpa'] !== null): ?>
                                <span class="gpa-badge"><?= htmlspecialchars($student['gpa']) ?></span>
                            <?php else: ?>
                                <span style="color:var(--text-muted);font-weight:400">N/A</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-label">Email</span>
                        <span class="profile-stat-value" style="font-size:11.5px;word-break:break-all"><?= htmlspecialchars($student['email']) ?></span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-label">Contact</span>
                        <span class="profile-stat-value"><?= !empty($student['contact_no']) ? htmlspecialchars($student['contact_no']) : '—' ?></span>
                    </div>
                </div>
            </div>

            <!-- ===== RIGHT: Detail / Edit Panel ===== -->
            <div class="detail-panel">

                <!-- DISPLAY MODE -->
                <div id="displayMode">
                    <div class="panel-header">
                        <span class="panel-title">Personal Details</span>
                        <button class="btn btn-edit" id="editBtn">Edit Profile</button>
                    </div>
                    <div class="panel-body">
                        <div class="info-grid">
                            <div class="info-row">
                                <span class="info-label">Student Number</span>
                                <span class="info-value" id="display_student_no"><?= htmlspecialchars($student['student_no']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Year Level</span>
                                <span class="info-value" id="display_year_level"><?= htmlspecialchars(yearLabel($student['year_level'])) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Last Name</span>
                                <span class="info-value" id="display_last_name"><?= htmlspecialchars($student['last_name']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">First Name</span>
                                <span class="info-value" id="display_first_name"><?= htmlspecialchars($student['first_name']) ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Middle Name</span>
                                <span class="info-value" id="display_middle_name"><?= htmlspecialchars($student['middle_name'] ?? 'N/A') ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Email Address</span>
                                <span class="info-value" id="display_email"><?= htmlspecialchars($student['email']) ?></span>
                            </div>
                            <div class="info-row full">
                                <span class="info-label">Course</span>
                                <span class="info-value" id="display_course"><?= htmlspecialchars($student['course_name'] ?? 'Not Assigned') ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">GPA</span>
                                <span class="info-value" id="display_gpa"><?= $student['gpa'] !== null ? htmlspecialchars($student['gpa']) : 'N/A' ?></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Contact Number</span>
                                <span class="info-value" id="display_contact_no"><?= !empty($student['contact_no']) ? htmlspecialchars($student['contact_no']) : 'N/A' ?></span>
                            </div>
                            <div class="info-row full">
                                <span class="info-label">Address</span>
                                <span class="info-value" id="display_address"><?= !empty($student['address']) ? htmlspecialchars($student['address']) : 'N/A' ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EDIT MODE -->
                <div id="editMode" style="display:none;">
                    <div class="panel-header">
                        <span class="panel-title">Edit Profile</span>
                    </div>
                    <div class="panel-body">
                        <form id="editForm">
                            <div class="edit-grid">

                                <div class="edit-field">
                                    <label for="edit_last_name">Last Name</label>
                                    <input type="text" id="edit_last_name" class="edit-input"
                                           value="<?= htmlspecialchars($student['last_name']) ?>" required>
                                </div>

                                <div class="edit-field">
                                    <label for="edit_first_name">First Name</label>
                                    <input type="text" id="edit_first_name" class="edit-input"
                                           value="<?= htmlspecialchars($student['first_name']) ?>" required>
                                </div>

                                <div class="edit-field">
                                    <label for="edit_middle_name">Middle Name</label>
                                    <input type="text" id="edit_middle_name" class="edit-input"
                                           value="<?= htmlspecialchars($student['middle_name'] ?? '') ?>">
                                </div>

                                <div class="edit-field">
                                    <label for="edit_email">Email Address</label>
                                    <input type="email" id="edit_email" class="edit-input"
                                           value="<?= htmlspecialchars($student['email']) ?>" required>
                                </div>

                                <div class="edit-field full">
                                    <label for="edit_course_id">Course</label>
                                    <select id="edit_course_id" class="edit-select" required>
                                        <option value="">— Select Course —</option>
                                        <?php foreach ($courses as $course): ?>
                                            <option value="<?= $course['course_id'] ?>"
                                                <?= ($student['course_id'] == $course['course_id']) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($course['course_code'] . ' — ' . $course['course_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="edit-field">
                                    <label for="edit_year_level">Year Level</label>
                                    <select id="edit_year_level" class="edit-select" required>
                                        <option value="">— Select Year —</option>
                                        <option value="1" <?= ($student['year_level'] == 1) ? 'selected' : '' ?>>1st Year</option>
                                        <option value="2" <?= ($student['year_level'] == 2) ? 'selected' : '' ?>>2nd Year</option>
                                        <option value="3" <?= ($student['year_level'] == 3) ? 'selected' : '' ?>>3rd Year</option>
                                        <option value="4" <?= ($student['year_level'] == 4) ? 'selected' : '' ?>>4th Year</option>
                                    </select>
                                </div>

                                <div class="edit-field">
                                    <label for="edit_contact_no">Contact Number</label>
                                    <input type="text" id="edit_contact_no" class="edit-input"
                                           value="<?= htmlspecialchars($student['contact_no'] ?? '') ?>">
                                </div>

                                <div class="edit-field full">
                                    <label for="edit_address">Address</label>
                                    <textarea id="edit_address" class="edit-input" rows="3"><?= htmlspecialchars($student['address'] ?? '') ?></textarea>
                                </div>

                            </div>

                            <div class="button-group">
                                <button type="submit" class="btn btn-save">Save Changes</button>
                                <button type="button" class="btn btn-cancel" id="cancelBtn">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div><!-- /.detail-panel -->
        </div><!-- /.info-page-grid -->

    </div><!-- /.page-body -->
</main>

<script>
$(document).ready(function () {

    $("#editBtn").click(function () {
        $("#displayMode").hide();
        $("#editMode").show();
        $("#messageBox").hide();
    });

    $("#cancelBtn").click(function () {
        $("#editMode").hide();
        $("#displayMode").show();
        $("#messageBox").hide();
    });

    $("#editForm").submit(function (e) {
        e.preventDefault();

        const formData = {
            last_name:   $("#edit_last_name").val(),
            first_name:  $("#edit_first_name").val(),
            middle_name: $("#edit_middle_name").val(),
            email:       $("#edit_email").val(),
            course_id:   $("#edit_course_id").val(),
            year_level:  $("#edit_year_level").val(),
            contact_no:  $("#edit_contact_no").val(),
            address:     $("#edit_address").val()
        };

        if (!formData.course_id)  { showMessage('Please select a course.', 'error');     return; }
        if (!formData.year_level) { showMessage('Please select a year level.', 'error'); return; }

        $("#editForm button").prop('disabled', true);

        $.ajax({
            url: '/SCHOLAR_DB/Student/Profile/updateInfo.php',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    $("#display_last_name").text(formData.last_name);
                    $("#display_first_name").text(formData.first_name);
                    $("#display_middle_name").text(formData.middle_name || 'N/A');
                    $("#display_email").text(formData.email);
                    $("#display_course").text(response.course_name);
                    $("#display_year_level").text(getYearLabel(formData.year_level));
                    $("#display_contact_no").text(formData.contact_no || 'N/A');
                    $("#display_address").text(formData.address || 'N/A');

                    showMessage(response.message, 'success');

                    setTimeout(function () {
                        $("#editMode").hide();
                        $("#displayMode").show();
                        $("#messageBox").fadeOut();
                    }, 1500);
                } else {
                    showMessage(response.message, 'error');
                }
                $("#editForm button").prop('disabled', false);
            },
            error: function () {
                showMessage('An error occurred. Please try again.', 'error');
                $("#editForm button").prop('disabled', false);
            }
        });
    });

    function showMessage(message, type) {
        $("#messageBox")
            .removeClass('message-success message-error')
            .addClass(type === 'success' ? 'message-success' : 'message-error')
            .html(message)
            .css('display', 'block')
            .hide()
            .fadeIn();

        if (type === 'error') {
            setTimeout(function () { $("#messageBox").fadeOut(); }, 4000);
        }
    }

    function getYearLabel(year) {
        const labels = { '1': '1st Year', '2': '2nd Year', '3': '3rd Year', '4': '4th Year' };
        return labels[year] || year + 'th Year';
    }
});
</script>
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