<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (!isset($_GET['id'])) { echo "No student selected."; exit; }

$id = $conn->real_escape_string($_GET['id']);

$query = $conn->query("
    SELECT s.*, c.course_name, c.course_code
    FROM students s
    LEFT JOIN courses c ON s.course_id = c.course_id
    WHERE s.student_id = '$id'
");

if ($query->num_rows === 0) { echo "Student not found."; exit; }
$s = $query->fetch_assoc();

// Get application history for this student
$appQuery = $conn->query("
    SELECT a.application_id, a.status, a.gpa_at_apply, a.academic_year,
           sc.scholarship_name
    FROM applications a
    JOIN scholarships sc ON a.scholarship_id = sc.scholarship_id
    WHERE a.student_id = '$id'
    ORDER BY a.application_id DESC
");
?>

<div class="modal-header">
    <span class="modal-title">Student Details</span>
    <button class="modal-close" onclick="closeModal()">×</button>
</div>

<div class="modal-body">

    <div class="view-section">
        <div class="view-section-title">Personal Information</div>
        <div class="view-grid">
            <div class="view-field">
                <span class="view-label">Student No.</span>
                <span class="view-value"><?= htmlspecialchars($s['student_no']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Full Name</span>
                <span class="view-value"><?= htmlspecialchars($s['last_name'] . ', ' . $s['first_name'] . ' ' . ($s['middle_name'] ?? '')) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Email</span>
                <span class="view-value"><?= htmlspecialchars($s['email']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Contact No.</span>
                <span class="view-value"><?= htmlspecialchars($s['contact_no'] ?? '—') ?></span>
            </div>
            <div class="view-field full">
                <span class="view-label">Address</span>
                <span class="view-value"><?= htmlspecialchars($s['address'] ?? '—') ?></span>
            </div>
        </div>
    </div>

    <div class="view-section">
        <div class="view-section-title">Academic Information</div>
        <div class="view-grid">
            <div class="view-field">
                <span class="view-label">Course</span>
                <span class="view-value"><?= htmlspecialchars($s['course_name'] ?? '—') ?> (<?= htmlspecialchars($s['course_code'] ?? '—') ?>)</span>
            </div>
            <div class="view-field">
                <span class="view-label">Year Level</span>
                <span class="view-value"><?= $s['year_level'] ? $s['year_level'] . ' Year' : '—' ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">GPA</span>
                <span class="view-value"><?= $s['gpa'] !== null ? number_format($s['gpa'], 2) : '—' ?></span>
            </div>
        </div>
    </div>

    <?php if ($appQuery && $appQuery->num_rows > 0): ?>
    <div class="view-section">
        <div class="view-section-title">Application History</div>
        <table class="tracking-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Scholarship</th>
                    <th>GPA</th>
                    <th>Academic Year</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($appQuery as $a): ?>
                <tr>
                    <td>#<?= $a['application_id'] ?></td>
                    <td><?= htmlspecialchars($a['scholarship_name']) ?></td>
                    <td><?= $a['gpa_at_apply'] ?></td>
                    <td><?= $a['academic_year'] ?></td>
                    <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>

<div class="modal-footer">
    <button class="btn-modal-cancel" onclick="closeModal()">Close</button>
</div>