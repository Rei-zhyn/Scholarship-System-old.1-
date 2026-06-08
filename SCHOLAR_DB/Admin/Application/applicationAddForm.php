<?php
    require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');

    $students = $conn->query("
        SELECT student_id, student_no, first_name, last_name 
        FROM students
        ORDER BY last_name ASC
    ");

    $scholarships = $conn->query("
        SELECT scholarship_id, scholarship_name 
        FROM scholarships
        ORDER BY scholarship_name ASC
    ");
?>

<div class="modal-header">
    <span class="modal-title">Add New Application</span>
    <button class="modal-close" onclick="closeModal()">&#215;</button>
</div>

<div class="modal-body">
    <form id="addApplicationForm">

        <div class="form-group">
            <label>Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                <?php foreach ($students as $s): ?>
                    <option value="<?= $s['student_id'] ?>">
                        <?= $s['student_no'] . " - " . $s['first_name'] . " " . $s['last_name'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Scholarship</label>
            <select name="scholarship_id" class="form-control" required>
                <option value="">-- Select Scholarship --</option>
                <?php foreach ($scholarships as $sch): ?>
                    <option value="<?= $sch['scholarship_id'] ?>"><?= $sch['scholarship_name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>GPA</label>
            <input type="text" name="gpa_at_apply" class="form-control" placeholder="e.g. 3.00" required>
        </div>

        <div class="form-group">
            <label>Academic Year</label>
            <input type="text" name="academic_year" class="form-control" placeholder="2025-2026" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
                <option value="withdrawn">Withdrawn</option>
            </select>
        </div>

    </form>
</div>

<div class="modal-footer">
    <button type="button" onclick="closeModal()" class="btn-modal-cancel">Cancel</button>
    <button type="button" onclick="$('#addApplicationForm').submit()" class="btn-modal-save">Add Record</button>
</div>

<script>
    $("#addApplicationForm").submit(function(e){
        e.preventDefault();
        $.ajax({
            url: "applicationAdd.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response){
                if(response.success){
                    closeModal();
                    showPopNotif("Application added successfully!", "success");
                    setTimeout(function(){
                        location.reload();
                    },2000);
                }else{
                    showPopNotif("Error: "+response.error,"error");
                }
            }
        });
    });
</script>