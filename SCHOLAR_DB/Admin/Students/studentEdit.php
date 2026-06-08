<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

// save edit students
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $student_id  = $conn->real_escape_string($_POST['student_id']);
    $student_no  = $conn->real_escape_string(trim($_POST['student_no']));
    $first_name  = $conn->real_escape_string(trim($_POST['first_name']));
    $last_name   = $conn->real_escape_string(trim($_POST['last_name']));
    $middle_name = $conn->real_escape_string(trim($_POST['middle_name'] ?? ''));
    $email       = $conn->real_escape_string(trim($_POST['email']));
    $contact_no  = $conn->real_escape_string(trim($_POST['contact_no'] ?? ''));
    $address     = $conn->real_escape_string(trim($_POST['address'] ?? ''));
    $course_id   = $conn->real_escape_string($_POST['course_id']);
    $year_level  = $conn->real_escape_string($_POST['year_level']);
    $gpa         = $conn->real_escape_string($_POST['gpa']);

    // Validate GPA
    if (!empty($gpa)) {
        if (!is_numeric($gpa)) {
            echo json_encode(['success' => false, 'error' => 'GPA must be a numeric value.']);
            exit;
        }
        if ($gpa < 1.00 || $gpa > 3.00) {
            echo json_encode(['success' => false, 'error' => 'GPA must be between 1.00 and 3.00.']);
            exit;
        }
    }

    // Check if email is taken by another student
    $emailCheck = $conn->query("
        SELECT student_id FROM students
        WHERE email = '$email' AND student_id != '$student_id'
    ");
    if ($emailCheck->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Email is already used by another student.']);
        exit;
    }

    // Check if student_no is taken by another student
    $noCheck = $conn->query("
        SELECT student_id FROM students
        WHERE student_no = '$student_no' AND student_id != '$student_id'
    ");
    if ($noCheck->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Student number is already used by another student.']);
        exit;
    }

    $gpa_sql = !empty($gpa) ? "'$gpa'" : 'NULL';

    $update = $conn->query("
        UPDATE students SET
            student_no  = '$student_no',
            first_name  = '$first_name',
            last_name   = '$last_name',
            middle_name = '$middle_name',
            email       = '$email',
            contact_no  = '$contact_no',
            address     = '$address',
            course_id   = '$course_id',
            year_level  = '$year_level',
            gpa         = $gpa_sql
        WHERE student_id = '$student_id'
    ");

    if ($update) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
    exit;
}

// Load edit form
if (!isset($_GET['student_id'])) { echo "No student selected."; exit; }

$id = $conn->real_escape_string($_GET['student_id']);

$query = $conn->query("
    SELECT * FROM students WHERE student_id = '$id'
");
if ($query->num_rows === 0) { echo "Student not found."; exit; }
$s = $query->fetch_assoc();

$courseList = $conn->query("SELECT course_id, course_code, course_name FROM courses ORDER BY course_name")->fetch_all(MYSQLI_ASSOC);
?>

<div class="modal-header">
    <span class="modal-title">Edit Student</span>
    <button class="modal-close" onclick="closeModal()">×</button>
</div>

<div class="modal-body">
    <form id="editStudentForm">
        <input type="hidden" name="student_id" value="<?= $s['student_id'] ?>">

        <div class="form-group">
            <label>Student Number</label>
            <input type="text" name="student_no" class="form-control"
                   value="<?= htmlspecialchars($s['student_no']) ?>" required>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px;">
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control"
                       value="<?= htmlspecialchars($s['last_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control"
                       value="<?= htmlspecialchars($s['first_name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name" class="form-control"
                       value="<?= htmlspecialchars($s['middle_name'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($s['email']) ?>" required>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_no" class="form-control"
                       value="<?= htmlspecialchars($s['contact_no'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>GPA</label>
                <input type="number" name="gpa" class="form-control"
                       step="0.01" min="1.00" max="3.00"
                       value="<?= $s['gpa'] !== null ? $s['gpa'] : '' ?>"
                       placeholder="e.g. 1.75">
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div class="form-group">
                <label>Course</label>
                <select name="course_id" class="form-control" required>
                    <?php foreach ($courseList as $c): ?>
                    <option value="<?= $c['course_id'] ?>"
                            <?= ($s['course_id'] == $c['course_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['course_code'] . ' — ' . $c['course_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Year Level</label>
                <select name="year_level" class="form-control" required>
                    <?php foreach ([1,2,3,4] as $y): ?>
                    <option value="<?= $y ?>" <?= ($s['year_level'] == $y) ? 'selected' : '' ?>>
                        <?= $y ?> Year
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($s['address'] ?? '') ?>">
        </div>

    </form>
</div>

<div class="modal-footer">
    <button class="btn-modal-cancel" onclick="closeModal()">Cancel</button>
    <button class="btn-modal-save" onclick="submitEditStudent()">Save Changes</button>
</div>