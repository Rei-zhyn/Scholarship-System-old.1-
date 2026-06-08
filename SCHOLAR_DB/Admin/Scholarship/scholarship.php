<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
include "../header.php";

$search        = $_GET['search'] ?? '';
$sort          = $_GET['sort']   ?? '';
$status_filter = $_GET['status'] ?? '';
$slots_filter  = $_GET['slots']  ?? '';

$where_sql = '';
if ($search !== '') {
    $s = $conn->real_escape_string($search);
    $where_sql = " AND (scholarship_name LIKE '%$s%' OR description LIKE '%$s%')";
}

$today = date('Y-m-d');
$filter_sql = '';
if ($status_filter === 'open')   $filter_sql .= " AND (start_date <= '$today' AND end_date >= '$today')";
if ($status_filter === 'closed') $filter_sql .= " AND end_date < '$today'";
if ($slots_filter  === 'available') $filter_sql .= " AND slots_available > 0";

$order_sql = ' ORDER BY scholarship_name ASC';
if ($sort === 'min_gpa_asc')  $order_sql = ' ORDER BY min_gpa ASC';
if ($sort === 'min_gpa_desc') $order_sql = ' ORDER BY min_gpa DESC';

$scholarships = $conn->query("
    SELECT
        s.scholarship_id,
        s.scholarship_name,
        s.min_gpa,
        s.max_gpa,
        s.slots_available,
        s.amount,
        s.start_date,
        s.end_date,
        (SELECT COUNT(*) FROM applications a WHERE a.scholarship_id = s.scholarship_id) AS total_applications
    FROM scholarships s
    WHERE 1=1 $where_sql $filter_sql $order_sql
");
?>

<!--------------------------------------------------- Page header --------------------------------------------------->
<div class="page-header">
    <h1 class="page-title">Scholarships</h1>
    <button class="btn-add" onclick="openAddScholarship()">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
        Add Scholarship
    </button>
</div>

<!--------------------------------------------------- Toolbar --------------------------------------------------->
<div class="toolbar">
    <div class="search-box">
        <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
        <input type="text" class="search-input" id="searchInput"
               placeholder="Search scholarships…"
               onkeyup="liveSearchTable()"
               value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="filter-container">
        <button class="filter-btn" onclick="filterButton(event)">
            <svg viewBox="0 0 24 24"><path d="M10 18h4v-2h-4v2zM3 6v2h18V6H3zm3 7h12v-2H6v2z"/></svg>
            Filter
        </button>
        <div class="filter-dropdown" id="filterDropdown">
            <div class="filter-header">
                <h4>Filters</h4>
                <button class="filter-clear" onclick="clearAllFilters()">Clear all</button>
            </div>

            <div class="filter-group">
                <label>GPA Requirement</label>
                <div class="filter-options">
                    <label><input type="checkbox" name="sort" value="min_gpa_asc"
                           <?= $sort === 'min_gpa_asc' ? 'checked' : '' ?>> Lowest to Highest</label>
                    <label><input type="checkbox" name="sort" value="min_gpa_desc"
                           <?= $sort === 'min_gpa_desc' ? 'checked' : '' ?>> Highest to Lowest</label>
                </div>
            </div>

            <div class="filter-group">
                <label>Status</label>
                <div class="filter-options">
                    <label><input type="checkbox" name="status" value="open"
                           <?= $status_filter === 'open' ? 'checked' : '' ?>> Open</label>
                    <label><input type="checkbox" name="status" value="closed"
                           <?= $status_filter === 'closed' ? 'checked' : '' ?>> Closed</label>
                </div>
            </div>

            <div class="filter-group">
                <label>Slots</label>
                <div class="filter-options">
                    <label><input type="checkbox" name="slots" value="available"
                           <?= $slots_filter === 'available' ? 'checked' : '' ?>> With Available Slots</label>
                </div>
            </div>

            <div class="filter-actions">
                <button class="filter-apply" onclick="applyScholarshipFilter()">Apply</button>
                <button class="filter-cancel" onclick="closeFilter()">Cancel</button>
            </div>
        </div>
    </div>
</div>

<!--------------------------------------------------- Data table --------------------------------------------------->
<div class="table-card">
    <table class="data-table" id="scholarshipsTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Scholarship Name</th>
                <th>Min GPA</th>
                <th>Max GPA</th>
                <th>Slots</th>
                <th>Applications</th>
                <th>Amount (₱)</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($scholarships && $scholarships->num_rows > 0): ?>
            <?php foreach ($scholarships as $s): ?>
            <tr>
                <td><?= $s['scholarship_id'] ?></td>
                <td><?= htmlspecialchars($s['scholarship_name']) ?></td>
                <td><?= $s['min_gpa'] ?></td>
                <td><?= $s['max_gpa'] ?></td>
                <td><?= $s['slots_available'] ?></td>
                <td><?= $s['total_applications'] ?></td>
                <td>₱<?= number_format($s['amount'] ?? 0, 2) ?></td>
                <td><?= $s['start_date'] ?? '—' ?></td>
                <td><?= $s['end_date']   ?? '—' ?></td>
                <td class="action-cell">
                    <button onclick="viewScholarship('<?= $s['scholarship_id'] ?>')" class="btn-view">View</button>
                    <button onclick="editScholarship('<?= $s['scholarship_id'] ?>')" class="btn-edit">Edit</button>
                    <button onclick="deleteScholarship('<?= $s['scholarship_id'] ?>')" class="btn-delete">Delete</button>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10" class="table-empty">No scholarships found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>


<!--------------------------------------------------- ADD / EDIT MODAL --------------------------------------------------->
<div id="scholarshipModal" class="modal">
    <div class="modal-dialog modal-dialog--lg">
        <div class="modal-header">
            <span class="modal-title" id="scholarshipModalTitle">Add Scholarship</span>
            <button class="modal-close" onclick="closeModal()">×</button>
        </div>
        <div class="modal-body">
            <form id="scholarshipForm" method="POST">
                <input type="hidden" name="scholarship_id" id="scholarship_id">

                <div class="form-group">
                    <label>Scholarship Name</label>
                    <input type="text" name="scholarship_name" id="scholarship_name"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Min GPA <small style="font-weight:400;text-transform:none;">(lowest accepted, e.g. 3.00)</small></label>
                    <input type="text" name="min_gpa" id="min_gpa"
                           class="form-control" placeholder="e.g. 3.00" required>
                </div>

                <div class="form-group">
                    <label>Max GPA <small style="font-weight:400;text-transform:none;">(best grade, e.g. 1.00)</small></label>
                    <input type="text" name="max_gpa" id="max_gpa"
                           class="form-control" placeholder="e.g. 1.00" required>
                </div>

                <div class="form-group">
                    <label>Slots Available</label>
                    <input type="number" name="slots_available" id="slots_available"
                           class="form-control" min="1" required>
                </div>

                <div class="form-group">
                    <label>Amount (₱)</label>
                    <input type="text" name="amount" id="amount"
                           class="form-control" placeholder="e.g. 15000.00" required>
                </div>

                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="start_date" class="form-control">
                </div>

                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" id="end_date" class="form-control">
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
            <button class="btn-modal-save" onclick="$('#scholarshipForm').submit()">Save</button>
        </div>
    </div>
</div>


<!--------------------------------------------------DELETE CONFIRM MODAL --------------------------------------------------->
<div id="deleteModal" class="modal">
    <div class="modal-dialog modal-dialog--sm">
        <div class="modal-header">
            <span class="modal-title">Confirm Delete</span>
            <button class="modal-close" onclick="closeDeleteModal()">×</button>
        </div>
        <div class="modal-body">
            <p style="color:var(--text-muted); line-height:1.6;">
                Are you sure you want to delete this scholarship?
                All linked applications will also be deleted.
            </p>
            <input type="hidden" id="delete_scholarship_id">
        </div>
        <div class="modal-footer">
            <button class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button class="btn-modal-delete" onclick="confirmDeleteScholarship()">Delete</button>
        </div>
    </div>
</div>


<!-------------------------------------------------- VIEW SCHOLARSHIP MODAL -------------------------------------------------->
<div id="viewScholarshipModal" class="modal">
    <div class="modal-dialog modal-dialog--lg" id="viewScholarshipContent"></div>
</div>


<!--------------------------------------------------- Pop notification --------------------------------------------------->
<div id="popNotif" class="popnotif"></div>

<script src="scholarship.js"></script>

    </div><!-- /.page-body -->
</main><!-- /.main-content -->
</body>
</html>