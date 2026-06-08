<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

if (!isset($_GET['id'])) { echo "No scholarship selected."; exit; }

$id = $conn->real_escape_string($_GET['id']);

$schQuery = $conn->query("
    SELECT scholarship_id, scholarship_name, description,
           min_gpa, max_gpa, slots_available, amount, start_date, end_date
    FROM scholarships WHERE scholarship_id = '$id'
");

if ($schQuery->num_rows === 0) { echo "Scholarship not found."; exit; }
$sch = $schQuery->fetch_assoc();

$statsQuery = $conn->query("
    SELECT status, COUNT(*) as total
    FROM applications WHERE scholarship_id = '$id'
    GROUP BY status
");
$stats = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'withdrawn' => 0];
if ($statsQuery) foreach ($statsQuery as $row) $stats[$row['status']] = $row['total'];

$today = date('Y-m-d');
if (!empty($sch['start_date']) && !empty($sch['end_date'])) {
    if ($today < $sch['start_date'])    { $status_label = 'Not Yet Open'; $status_key = 'withdrawn'; }
    elseif ($today > $sch['end_date']) { $status_label = 'Closed';       $status_key = 'rejected'; }
    else                                { $status_label = 'Open';         $status_key = 'approved'; }
} else {
    $status_label = 'No dates set'; $status_key = 'withdrawn';
}
?>

<div class="modal-header">
    <span class="modal-title">Scholarship Details</span>
    <button class="modal-close" onclick="closeModal()">×</button>
</div>
<div class="modal-body">

    <div class="view-section">
        <div class="view-section-title">Scholarship Information</div>
        <div class="view-grid">
            <div class="view-field">
                <span class="view-label">ID</span>
                <span class="view-value">#<?= $sch['scholarship_id'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Status</span>
                <span class="view-value">
                    <span class="badge badge-<?= $status_key ?>"><?= $status_label ?></span>
                </span>
            </div>
            <div class="view-field full">
                <span class="view-label">Name</span>
                <span class="view-value"><?= htmlspecialchars($sch['scholarship_name']) ?></span>
            </div>
            <div class="view-field full">
                <span class="view-label">Description</span>
                <span class="view-value"><?= htmlspecialchars($sch['description'] ?? '—') ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Min GPA</span>
                <span class="view-value"><?= $sch['min_gpa'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Max GPA</span>
                <span class="view-value"><?= $sch['max_gpa'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Slots Available</span>
                <span class="view-value"><?= $sch['slots_available'] ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Amount</span>
                <span class="view-value">₱<?= number_format($sch['amount'] ?? 0, 2) ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">Start Date</span>
                <span class="view-value"><?= $sch['start_date'] ?? '—' ?></span>
            </div>
            <div class="view-field">
                <span class="view-label">End Date</span>
                <span class="view-value"><?= $sch['end_date'] ?? '—' ?></span>
            </div>
        </div>
    </div>

    <div class="view-section">
        <div class="view-section-title">Application Summary</div>
        <table class="tracking-table">
            <thead>
                <tr><th>Status</th><th>Count</th></tr>
            </thead>
            <tbody>
                <?php foreach ($stats as $s => $count): ?>
                <tr>
                    <td><span class="badge badge-<?= $s ?>"><?= ucfirst($s) ?></span></td>
                    <td><?= $count ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
<div class="modal-footer">
    <button class="btn-modal-cancel" onclick="closeModal()">Close</button>
</div>