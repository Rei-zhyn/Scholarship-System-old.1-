<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (!isset($_GET['id'])) { echo "No application selected."; exit; }

$id = $conn->real_escape_string($_GET['id']);

$appQuery = $conn->query("
    SELECT
        a.application_id, a.gpa_at_apply, a.academic_year, a.year_level,
        a.status, a.remarks, a.evaluated_at,
        s.first_name, s.last_name, s.student_no, s.email, s.contact_no,
        sc.scholarship_name, sc.min_gpa, sc.max_gpa,
        c.course_name,
        adm.full_name AS evaluated_by_name
    FROM applications a
    JOIN students s       ON a.student_id     = s.student_id
    JOIN scholarships sc  ON a.scholarship_id = sc.scholarship_id
    LEFT JOIN courses c   ON s.course_id      = c.course_id
    LEFT JOIN admins adm  ON a.evaluated_by   = adm.admin_id
    WHERE a.application_id = '$id'
");

if ($appQuery->num_rows === 0) { echo "Application not found."; exit; }
$app = $appQuery->fetch_assoc();

$gpa      = (float) $app['gpa_at_apply'];
$min_gpa  = (float) $app['min_gpa'];
$max_gpa  = (float) $app['max_gpa'];
$eligible = ($gpa >= $max_gpa && $gpa <= $min_gpa);

$trackingQuery = $conn->query("
    SELECT old_status, new_status, changed_at
    FROM application_tracking
    WHERE application_id = '$id'
    ORDER BY changed_at ASC
");
?>

<div class="modal-header">
    <span class="modal-title">Application Details</span>
    <button class="modal-close" onclick="closeModal()">×</button>
</div>
<div class="modal-body">

    <div class="view-section">
        <div class="view-section-title">Student Information</div>
        <div class="view-grid">
            <div class="view-field">
                <span class="view-label">Student No.</span>
                <span class="view-value"><?= htmlspecialchars($app['student_no']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Full Name</span>
                <span class="view-value"><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Email</span>
                <span class="view-value"><?= htmlspecialchars($app['email']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Contact No.</span>
                <span class="view-value"><?= htmlspecialchars($app['contact_no'] ?? '—') ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Course</span>
                <span class="view-value"><?= htmlspecialchars($app['course_name'] ?? '—') ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Year Level</span>
                <span class="view-value"><?= $app['year_level'] ?? '—' ?></span>
            </div>
        </div>
    </div>

    <div class="view-section">
        <div class="view-section-title">Application Details</div>
        <div class="view-grid">
            <div class="view-field">
                <span class="view-label">Application ID</span>
                <span class="view-value">#<?= $app['application_id'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Scholarship</span>
                <span class="view-value"><?= htmlspecialchars($app['scholarship_name']) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">GPA at Apply</span>
                <span class="view-value"><?= $app['gpa_at_apply'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Academic Year</span>
                <span class="view-value"><?= $app['academic_year'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Eligibility</span>
                <span class="view-value">
                    <span class="badge badge-<?= $eligible ? 'approved' : 'rejected' ?>">
                        <?= $eligible ? 'Eligible' : 'Not Eligible' ?>
                    </span>
                    <span style="font-size:11px; color:var(--text-muted); margin-left:6px;">
                        (Requires GPA <?= $app['max_gpa'] ?> – <?= $app['min_gpa'] ?>)
                    </span>
                </span>
            </div>
            <div class="view-field">
                <span class="view-label">Status</span>
                <span class="view-value">
                    <span class="badge badge-<?= $app['status'] ?>"><?= ucfirst($app['status']) ?></span>
                </span>
            </div>
            <div class="view-field full">
                <span class="view-label">Remarks</span>
                <span class="view-value"><?= htmlspecialchars($app['remarks'] ?? '—') ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Evaluated By</span>
                <span class="view-value"><?= htmlspecialchars($app['evaluated_by_name'] ?? '—') ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Evaluated At</span>
                <span class="view-value"><?= $app['evaluated_at'] ?? '—' ?></span>
            </div>
        </div>
    </div>

    <?php if ($trackingQuery && $trackingQuery->num_rows > 0): ?>
    <div class="view-section">
        <div class="view-section-title">Status History</div>
        <table class="tracking-table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>To</th>
                    <th>Date &amp; Time</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($trackingQuery as $log): ?>
                <tr>
                    <td><?= $log['old_status'] ? ucfirst($log['old_status']) : 'New' ?></td>
                    <td><span class="badge badge-<?= $log['new_status'] ?>"><?= ucfirst($log['new_status']) ?></span></td>
                    <td><?= $log['changed_at'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php if ($app['status'] === 'pending'): ?>
    <div class="view-section">
        <div class="view-section-title">Evaluation</div>
        <div class="form-group">
            <label>Remarks (optional)</label>
            <textarea id="evalRemarks" class="eval-remarks"
                      placeholder="Enter remarks before approving or rejecting…"></textarea>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /.modal-body -->

<div class="modal-footer">
    <button class="btn-modal-cancel" onclick="closeModal()">Close</button>
    <?php if ($app['status'] === 'pending'): ?>
    <button class="btn-modal-reject eval-btn"
            data-id="<?= $app['application_id'] ?>"
            data-action="rejected"
            data-eligible="<?= $eligible ? '1' : '0' ?>">
        Reject
    </button>
    <button class="btn-modal-approve eval-btn"
            data-id="<?= $app['application_id'] ?>"
            data-action="approved"
            data-eligible="<?= $eligible ? '1' : '0' ?>">
        Approve
    </button>
    <?php endif; ?>
</div>

<!---------------------------------------------------Eval confirm sub-modal--------------------------------------------------->
<div id="evalConfirmModal" class="modal" style="z-index:1100;">
    <div class="modal-dialog modal-dialog--sm">
        <div class="modal-header">
            <span class="modal-title" id="evalConfirmTitle"></span>
            <button class="modal-close" id="evalConfirmNo">×</button>
        </div>
        <div class="modal-body">
            <p id="evalConfirmMessage" style="color:var(--text-muted); line-height:1.6;"></p>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" id="evalConfirmNoBtn">No, go back</button>
            <button class="btn-modal-save"   id="evalConfirmYes">Yes, proceed</button>
        </div>
    </div>
</div>