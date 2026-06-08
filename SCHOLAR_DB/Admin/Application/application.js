// OPEN ADD APPLICATION
function openAddApplication() {
    $.ajax({
        url: "applicationAddForm.php",
        success: function(response) {
            $("#viewApplicationContent").html(response);
            $("#viewApplicationModal").fadeIn();
        }
    });
}

// CLOSE ANY MODAL
function closeModal() {
    $(".modal").fadeOut();
}

// VIEW APPLICATION
function viewApplication(id) {
    $.ajax({
        url: "applicationView.php",
        data: { id: id },
        success: function(response) {
            $("#viewApplicationContent").html(response);
            $("#viewApplicationModal").fadeIn();
        }
    });
}

// EDIT APPLICATION
function editApplication(application_id) {
    
    $("#applicationForm")[0].reset();
    $("#application_id").val("");

    $.get("applicationEdit.php", { application_id: application_id }, function(data) {
        let app = JSON.parse(data);

        if (app.error) {
            showPopNotif("Error: " + app.error, "error");
            return;
        }

        $("#applicationModal h2").text("Edit Application");

        $("#application_id").val(app.application_id);
        $("#student_id").val(app.student_id);
        $("#scholarship_id").val(app.scholarship_id);
        $("#gpa_at_apply").val(app.gpa_at_apply);
        $("#academic_year").val(app.academic_year);
        $("#status").val(app.status);

        $("#applicationModal").fadeIn();
    });
}

// ADD / UPDATE FORM SUBMIT
$(document).on("submit", "#applicationForm", function(e) {
    e.preventDefault();
    let application_id = $("#application_id").val();
    let url = application_id === "" ? "applicationAdd.php" : "applicationEdit.php";

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {
            response = response.trim();
            if (response === "success") {
                closeModal();
                showPopNotif(
                    application_id === "" ? "Application added!" : "Application updated!",
                    "success"
                );
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showPopNotif("Error: " + response, "error");
            }
        }
    });
});

// DELETE APPLICATION
function deleteApplication(application_id) {
    $("#delete_application_id").val(application_id);
    $("#deleteModal").fadeIn();
}

function closeDeleteModal() {
    $("#deleteModal").fadeOut();
}

function confirmDeleteApplication() {
    let application_id = $("#delete_application_id").val();
    $.ajax({
        url: "applicationDelete.php",
        type: "POST",
        data: { application_id: application_id },
        success: function(response) {
            response = response.trim();
            if (response === "success") {
                closeDeleteModal();
                showPopNotif("Application deleted successfully!", "success");
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showPopNotif("Error: " + response, "error");
            }
        }
    });
}

// --------------------------------APPROVE/REJECT ERROR HANDLING-------------------------------------------

// Approve / Reject)
$(document).on("click", ".eval-btn", function() {
    let application_id = $(this).data("id");
    let action         = $(this).data("action");
    let is_eligible    = $(this).data("eligible"); // "1" or "0"

    //error handling (confirmation)
    let needsConfirm = false;
    let confirmTitle   = "";
    let confirmMessage = "";

    if (action === "approved" && is_eligible == "0") {
        needsConfirm   = true;
        confirmTitle   = "Student is Not Eligible";
        confirmMessage = "This student's GPA does not meet the scholarship's requirements. Are you sure you want to approve this application anyway?";
    } else if (action === "rejected" && is_eligible == "1") {
        needsConfirm   = true;
        confirmTitle   = "Student is Eligible";
        confirmMessage = "This student's GPA qualifies for this scholarship. Are you sure you want to reject this application?";
    }

    if (needsConfirm) {
        // confirmations
        $("#evalConfirmTitle").text(confirmTitle);
        $("#evalConfirmMessage").text(confirmMessage);
        $("#evalConfirmModal").fadeIn();

        if (action === "approved") {
            $("#evalConfirmYes").css({ "background": "#1384d5", "border-color": "#1384d5" });
        } else {
            $("#evalConfirmYes").css({ "background": "#a40000", "border-color": "#a40000" });
        }

        // Remove old handlers to prevent stacking
        $("#evalConfirmNo").off("click").on("click", function() {
            $("#evalConfirmModal").fadeOut();
        });

        $("#evalConfirmYes").off("click").on("click", function() {
            $("#evalConfirmModal").fadeOut();
            sendEvaluation(application_id, action);
        });

    } else {
        sendEvaluation(application_id, action);
    }
});

function sendEvaluation(application_id, action) {
    let remarks = $("#evalRemarks").val();

    $.ajax({
        url: "applicationEvaluate.php",
        type: "POST",
        data: {
            application_id: application_id,
            action: action,
            remarks: remarks
        },
        dataType: "json",
        success: function(response) {
            if (response.success) {
                closeModal();
                showPopNotif(
                    action === "approved"
                        ? "Application approved successfully!"
                        : "Application rejected.",
                    "success"
                );
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showPopNotif("Error: " + response.error, "error");
            }
        },
        error: function(xhr) {
            showPopNotif("Request failed: " + xhr.responseText, "error");
        }
    });
}

// --------------------------------NOTIFICATION-------------------------------------------

// POP NOTIFICATION
function showPopNotif(message, type) {
    var color = type === "success" ? "#2e7d32" : "#a40000";
    var notif = $('<div class="popnotif">' + message + '</div>').css({
        "background": color,
        "right": "-300px"
    });
    $("body").append(notif);
    notif.animate({ right: "30px" }, "slow")
         .delay(2000)
         .animate({ right: "-300px" }, "slow", function() {
             $(this).remove();
         });
}



// --------------------------------CLOSE MODAL-------------------------------------------
$(document).ready(function() {

    // Close when clicking outside modal
    $(window).click(function(event) {
        if ($(event.target).hasClass('modal')) {
            $(event.target).fadeOut();
        }
    });

    // Prevent closing when clicking inside modal content
    $(document).on("click", ".modal-content", function(event) {
        if (!$(event.target).hasClass("eval-btn") && !$(event.target).closest(".eval-btn").length) {
            event.stopPropagation();
        }
    });

    // Close with ESC key
    $(document).keydown(function(event) {
        if (event.key === "Escape") {
            $('.modal:visible').fadeOut();
        }
    });

});



// ---------------------------------------SEARCH-------------------------------------------
function liveSearchTable() {
    var input  = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table  = document.getElementById('applicationsTable');
    var rows   = table.getElementsByTagName('tr');
    var found  = 0;

    for (var i = 1; i < rows.length; i++) {
        var studentCol     = rows[i].getElementsByTagName('td')[1]; // Student name
        var scholarshipCol = rows[i].getElementsByTagName('td')[2]; // Scholarship name

        if (studentCol || scholarshipCol) {
            var studentText     = studentCol     ? (studentCol.textContent     || studentCol.innerText)     : '';
            var scholarshipText = scholarshipCol ? (scholarshipCol.textContent || scholarshipCol.innerText) : '';

            if (studentText.toUpperCase().indexOf(filter)     > -1 ||
                scholarshipText.toUpperCase().indexOf(filter) > -1) {
                rows[i].style.display = '';
                found++;
            } else {
                rows[i].style.display = 'none';
            }
        }
    }

    var noRow = document.getElementById('noResult');
    if (found === 0 && filter !== '') {
        if (!noRow) {
            var newRow   = table.insertRow();
            newRow.id    = 'noResult';
            var colCount = document.querySelectorAll('#applicationsTable th').length;
            var newCell  = newRow.insertCell(0);
            newCell.colSpan         = colCount;
            newCell.style.textAlign = 'center';
            newCell.style.padding   = '20px';
            newCell.innerHTML       = 'No applications found.';
        }
    } else {
        if (noRow) { noRow.remove(); }
    }
}

// ---------------------------------------FILTER-------------------------------------------
//  dropdown filter button 
function filterButton() {
    var dropdown = document.getElementById('filterDropdown');
    if (dropdown.style.display == 'block') {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
    }
}
// close or hide
function closeFilter() {
    document.getElementById('filterDropdown').style.display = 'none';
}
// clear
function clearAllFilters() {
    var checkboxes = document.querySelectorAll('#filterDropdown input[type="checkbox"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = false;
    });
}
// function kpg nag cclick ka sa checkboxes and nagrreload na sa page
function applyFilterCheckbox() {
    var statuses = [];
    var alphabetical = [];
    var years = [];
    
    document.querySelectorAll('input[name="status"]:checked').forEach(function(cb) {
        statuses.push(cb.value);
    });
    
    document.querySelectorAll('input[name="alphabetical"]:checked').forEach(function(cb) {
        alphabetical.push(cb.value);
    });
    
    document.querySelectorAll('input[name="academic_year"]:checked').forEach(function(cb) {
        years.push(cb.value);
    });
    
    var url = 'application.php?';
    if(statuses.length) url += 'status=' + statuses.join(',') + '&';
    if(alphabetical.length) url += 'alphabetical=' + alphabetical.join(',') + '&';
    if(years.length) url += 'academic_year=' + years.join(',');
    
    window.location.href = url;
}

// Close modal when clicking outside
$(window).click(function(event) {
    if ($(event.target).hasClass('modal') && event.target.id == 'filterModal') {
        closeFilterModal();
    }
});