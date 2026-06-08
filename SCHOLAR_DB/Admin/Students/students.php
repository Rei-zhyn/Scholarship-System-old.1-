<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
include "../header.php";

$search = $_GET['search'] ?? '';
$course = $_GET['course'] ?? '';
$year   = $_GET['year']   ?? '';

$where_sql = 'WHERE 1=1';

if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where_sql .= " AND (s.first_name LIKE '%$s%'
                     OR s.last_name  LIKE '%$s%'
                     OR s.student_no LIKE '%$s%'
                     OR s.email      LIKE '%$s%')";
}
if ($course !== '') {
    $c = $conn->real_escape_string($course);
    $where_sql .= " AND s.course_id = '$c'";
}
if ($year !== '') {
    $y = $conn->real_escape_string($year);
    $where_sql .= " AND s.year_level = '$y'";
}

$students = $conn->query("
    SELECT s.student_id, s.student_no, s.first_name, s.last_name,
           s.email, s.year_level, s.gpa, c.course_code
    FROM students s
    LEFT JOIN courses c ON s.course_id = c.course_id
    $where_sql
    ORDER BY s.last_name ASC, s.first_name ASC
");

$courseList = $conn->query("SELECT course_id, course_code, course_name FROM courses ORDER BY course_name")->fetch_all(MYSQLI_ASSOC);
?>

<!-- Page header -->
<div class="page-header">
    <h1 class="page-title">Registered Students</h1>
</div>

<!--------------------------------------------------- Toolbar: search + filter --------------------------------------------------->
<div class="toolbar">
    <div class="search-box">
        <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Search by name, student no, or email…"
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
                <label>Course</label>
                <div class="filter-options">
                    <?php foreach ($courseList as $c): ?>
                    <label>
                        <input type="radio" name="course" value="<?= $c['course_id'] ?>"
                               <?= ($course == $c['course_id']) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($c['course_code']) ?>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-group">
                <label>Year Level</label>
                <div class="filter-options">
                    <?php foreach ([1,2,3,4] as $y): ?>
                    <label>
                        <input type="radio" name="year" value="<?= $y ?>"
                               <?= ($year == $y) ? 'checked' : '' ?>>
                        <?= $y ?> Year
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-actions">
                <button class="filter-apply" onclick="applyStudentFilter()">Apply</button>
                <button class="filter-cancel" onclick="closeFilter()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!-- Data table -->
<div class="table-card">
    <table class="data-table" id="studentsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student No.</th>
                <th>Name</th>
                <th>Course</th>
                <th>Year</th>
                <th>GPA</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($students && $students->num_rows > 0): ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><?= $s['student_id'] ?></td>
                <td><?= htmlspecialchars($s['student_no']) ?></td>
                <td><?= htmlspecialchars($s['last_name'] . ', ' . $s['first_name']) ?></td>
                <td><?= htmlspecialchars($s['course_code'] ?? '—') ?></td>
                <td><?= $s['year_level'] ?></td>
                <td><?= $s['gpa'] !== null ? number_format($s['gpa'], 2) : '—' ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td class="action-cell">
                    <button onclick="viewStudent('<?= $s['student_id'] ?>')" class="btn-view">View</button>
                    <button onclick="editStudent('<?= $s['student_id'] ?>')" class="btn-edit">Edit</button>
                    <button onclick="deleteStudent('<?= $s['student_id'] ?>')" class="btn-delete">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8" class="table-empty">No students found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>


<!-- ── VIEW STUDENT MODAL ── -->
<div id="viewStudentModal" class="modal">
    <div class="modal-dialog modal-dialog--lg" id="viewStudentContent"></div>
</div>


<!-- ── EDIT STUDENT MODAL ── -->
<div id="editStudentModal" class="modal">
    <div class="modal-dialog" id="editStudentContent"></div>
</div>


<!-- ── DELETE CONFIRM MODAL ── -->
<div id="deleteStudentModal" class="modal">
    <div class="modal-dialog modal-dialog--sm">
        <div class="modal-header">
            <span class="modal-title">Confirm Delete</span>
            <button class="modal-close" onclick="closeStudentDeleteModal()">×</button>
        </div>
        <div class="modal-body">
            <p style="color:var(--text-muted); line-height:1.6;">
                Are you sure you want to delete this student? This will also delete all their applications and cannot be undone.
            </p>
            <input type="hidden" id="delete_student_id">
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" onclick="closeStudentDeleteModal()">Cancel</button>
            <button class="btn-modal-delete" onclick="confirmDeleteStudent()">Delete</button>
        </div>
    </div>
</div>


<!-- Pop notification -->
<div id="popNotif" class="popnotif"></div>

<script src="students.js"></script>

    </div><!-- /.page-body -->
</main><!-- /.main-content -->
</body>
</html>