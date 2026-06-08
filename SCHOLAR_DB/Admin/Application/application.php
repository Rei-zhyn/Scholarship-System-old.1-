<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
include "../header.php";

// Search
$search        = $_GET['search']        ?? '';
$status        = $_GET['status']        ?? '';
$alphabetical  = $_GET['alphabetical']  ?? '';
$academic_year = $_GET['academic_year'] ?? '';

$status_array       = !empty($status)        ? explode(',', $status)        : [];
$alphabetical_array = !empty($alphabetical)  ? explode(',', $alphabetical)  : [];
$year_array         = !empty($academic_year) ? explode(',', $academic_year) : [];

$where_sql = '';
if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where_sql = " AND (students.first_name LIKE '%$s%'
                    OR students.last_name  LIKE '%$s%'
                    OR scholarships.scholarship_name LIKE '%$s%')";
}

$filter_sql = '';
if (!empty($status_array)) {
    $list = "'" . implode("','", array_map([$conn, 'real_escape_string'], $status_array)) . "'";
    $filter_sql .= " AND applications.status IN ($list)";
}
if (!empty($year_array)) {
    $list = "'" . implode("','", array_map([$conn, 'real_escape_string'], $year_array)) . "'";
    $filter_sql .= " AND applications.academic_year IN ($list)";
}

// WHERE 1=1 is always true, making it easy to append
$order_sql = ' ORDER BY applications.application_id DESC';
if (in_array('last_name',  $alphabetical_array)) $order_sql = ' ORDER BY students.last_name ASC';
elseif (in_array('first_name', $alphabetical_array)) $order_sql = ' ORDER BY students.first_name ASC';

$applications = $conn->query("
    SELECT
        applications.application_id,
        students.first_name,
        students.last_name,
        scholarships.scholarship_name,
        applications.gpa_at_apply,
        applications.academic_year,
        applications.status
    FROM applications
    JOIN students     ON applications.student_id     = students.student_id
    JOIN scholarships ON applications.scholarship_id = scholarships.scholarship_id
    WHERE 1=1 $where_sql $filter_sql $order_sql
");

$studentList     = $conn->query("SELECT student_id, first_name, last_name FROM students")->fetch_all(MYSQLI_ASSOC);
$scholarshipList = $conn->query("SELECT scholarship_id, scholarship_name FROM scholarships")->fetch_all(MYSQLI_ASSOC);
?>

<!-------------------------------------------- Page header ---------------------------------------------------->
<div class="page-header">
    <h1 class="page-title">Applications</h1>
    <button class="btn-add" onclick="openAddApplication()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        Add Application
    </button>
</div>

<!----------------------------------------- Toolbar: search + filter ------------------------------------------------------->
<div class="toolbar">
    <div class="search-box">
        <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Search by student or scholarship…"
               onkeyup="liveSearchTable()"
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="filter-container">
        <button class="filter-btn" onclick="filterButton()">
            <svg viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
            Filter
        </button>
        <div class="filter-dropdown" id="filterDropdown">
            <div class="filter-header">
                <h4>Filters</h4>
                <button class="filter-clear" onclick="clearAllFilters()">Clear all</button>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <div class="filter-options">
                    <?php foreach (['pending','approved','rejected','withdrawn'] as $s): ?>
                    <label>
                        <input type="checkbox" name="status" value="<?= $s ?>"
                               <?= in_array($s, $status_array) ? 'checked' : '' ?>>
                        <?= ucfirst($s) ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-group">
                <label>Sort Name</label>
                <div class="filter-options">
                    <label><input type="checkbox" name="alphabetical" value="last_name"
                           <?= in_array('last_name', $alphabetical_array) ? 'checked' : '' ?>> By Last Name</label>
                    <label><input type="checkbox" name="alphabetical" value="first_name"
                           <?= in_array('first_name', $alphabetical_array) ? 'checked' : '' ?>> By First Name</label>
                </div>
            </div>

            <div class="filter-group">
                <label>Academic Year</label>
                <div class="filter-options">
                    <?php
                    $yq = $conn->query("SELECT DISTINCT academic_year FROM applications ORDER BY academic_year DESC");
                    while ($yr = $yq->fetch_assoc()):
                    ?>
                    <label>
                        <input type="checkbox" name="academic_year"
                               value="<?= $yr['academic_year'] ?>"
                               <?= in_array($yr['academic_year'], $year_array) ? 'checked' : '' ?>>
                        <?= $yr['academic_year'] ?>
                    </label>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="filter-actions">
                <button class="filter-apply" onclick="applyFilterCheckbox()">Apply</button>
                <button class="filter-cancel" onclick="closeFilter()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!---------------- Data table ----------------------->
<div class="table-card">
    <table class="data-table" id="applicationsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Scholarship</th>
                <th>GPA</th>
                <th>Academic Year</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($applications && $applications->num_rows > 0): ?>
            <?php foreach ($applications as $a): ?>
            <tr>
                <td><?= $a['application_id'] ?></td>
                <td><?= htmlspecialchars($a['first_name'] . ' ' . $a['last_name']) ?></td>
                <td><?= htmlspecialchars($a['scholarship_name']) ?></td>
                <td><?= $a['gpa_at_apply'] ?></td>
                <td><?= $a['academic_year'] ?></td>
                <td><span class="badge badge-<?= $a['status'] ?>"><?= ucfirst($a['status']) ?></span></td>
                <td class="action-cell">
                    <button onclick="viewApplication('<?= $a['application_id'] ?>')" class="btn-view">View</button>
                    <button onclick="editApplication('<?= $a['application_id'] ?>')" class="btn-edit">Edit</button>
                    <button onclick="deleteApplication('<?= $a['application_id'] ?>')" class="btn-delete">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" class="table-empty">No applications found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>


<!-------------------------------------- ADD / EDIT MODAL ----------------------------- -->
<div id="applicationModal" class="modal">
    <div class="modal-dialog">
        <div class="modal-header">
            <span class="modal-title" id="applicationModalTitle">Add Application</span>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="applicationForm" method="POST">
                <input type="hidden" name="application_id" id="application_id">

                <div class="form-group">
                    <label>Student</label>
                    <select name="student_id" id="student_id" class="form-control" required>
                        <?php foreach ($studentList as $s): ?>
                        <option value="<?= $s['student_id'] ?>">
                            <?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Scholarship</label>
                    <select name="scholarship_id" id="scholarship_id" class="form-control" required>
                        <?php foreach ($scholarshipList as $sch): ?>
                        <option value="<?= $sch['scholarship_id'] ?>">
                            <?= htmlspecialchars($sch['scholarship_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>GPA</label>
                    <input type="text" name="gpa_at_apply" id="gpa_at_apply"
                           class="form-control" placeholder="e.g. 1.75" required>
                </div>

                <div class="form-group">
                    <label>Academic Year</label>
                    <input type="text" name="academic_year" id="academic_year"
                           class="form-control" placeholder="2025-2026" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="withdrawn">Withdrawn</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
            <button class="btn-modal-save" onclick="$('#applicationForm').submit()">Save</button>
        </div>
    </div>
</div>


<!----------------------------- DELETE CONFIRM MODAL ------------------------------------------------>
<div id="deleteModal" class="modal">
    <div class="modal-dialog modal-dialog--sm">
        <div class="modal-header">
            <span class="modal-title">Confirm Delete</span>
            <button class="modal-close" onclick="closeDeleteModal()">×</button>
        </div>
        <div class="modal-body">
            <p style="color:var(--text-muted); line-height:1.6;">
                Are you sure you want to delete this application? This action cannot be undone.
            </p>
            <input type="hidden" id="delete_application_id">
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn-modal-delete" onclick="confirmDeleteApplication()">Delete</button>
        </div>
    </div>
</div>


<!----------------------------- VIEW APPLICATION MODAL ----------------------------->
<div id="viewApplicationModal" class="modal">
    <div class="modal-dialog modal-dialog--lg" id="viewApplicationContent"></div>
</div>


<!-- Pop notification -->
<div id="popNotif" class="popnotif"></div>

<script src="application.js"></script>

    </div><!-- /.page-body -->
</main><!-- /main-content -->
</body>
</html>