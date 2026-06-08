<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/SCHOLAR_DB/config.php');
?>

<div class="modal-header">
    <span class="modal-title">Add New Scholarship</span>
    <button class="modal-close" onclick="closeModal()">&#215;</button>
</div>

<div class="modal-body">
    <form id="addScholarshipForm">

        <div class="form-group">
            <label>Scholarship Name</label>
            <input type="text" name="scholarship_name" class="form-control" placeholder="e.g. Academic Excellence" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Brief description of the scholarship..."></textarea>
        </div>

        <div class="form-group">
            <label>Min GPA</label>
            <input type="text" name="min_gpa" class="form-control" placeholder="e.g. 3.00" required>
        </div>

        <div class="form-group">
            <label>Max GPA</label>
            <input type="text" name="max_gpa" class="form-control" placeholder="e.g. 1.00" required>
        </div>

        <div class="form-group">
            <label>Slots Available</label>
            <input type="number" name="slots_available" class="form-control" min="1" placeholder="e.g. 10" required>
        </div>

        <div class="form-group">
            <label>Amount (&#8369;)</label>
            <input type="text" name="amount" class="form-control" placeholder="e.g. 15000.00" required>
        </div>

        <div class="form-group">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control">
        </div>

        <div class="form-group">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control">
        </div>

    </form>
</div>

<div class="modal-footer">
    <button type="button" onclick="closeModal()" class="btn-modal-cancel">Cancel</button>
    <button type="button" onclick="$('#addScholarshipForm').submit()" class="btn-modal-save">Add Record</button>
</div>

<script>
    $("#addScholarshipForm").submit(function(e) {
        e.preventDefault();
        $.ajax({
            url: "scholarshipAdd.php",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    closeModal();
                    showPopNotif("Scholarship added successfully!", "success");
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    showPopNotif("Error: " + response.error, "error");
                }
            }
        });
    });
</script>