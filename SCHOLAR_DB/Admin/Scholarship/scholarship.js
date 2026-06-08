// OPEN ADD SCHOLARSHIP
function openAddScholarship() {
    $.ajax({
        url: "scholarshipAddForm.php",
        success: function(response) {
            $("#viewScholarshipContent").html(response);
            $("#viewScholarshipModal").fadeIn();
        }
    });
}

// CLOSE ANY MODAL
function closeModal() {
    $(".modal").fadeOut();
}

// VIEW SCHOLARSHIP
function viewScholarship(id) {
    $.ajax({
        url: "scholarshipView.php",
        data: { id: id },
        success: function(response) {
            $("#viewScholarshipContent").html(response);
            $("#viewScholarshipModal").fadeIn();
        }
    });
}

// EDIT SCHOLARSHIP
function editScholarship(scholarship_id) {

    // Reset form before filling
    $("#scholarshipForm")[0].reset();
    $("#scholarship_id").val("");

    $.get("scholarshipEdit.php", { scholarship_id: scholarship_id }, function(data) {
        let sch = JSON.parse(data);

        if (sch.error) {
            showPopNotif("Error: " + sch.error, "error");
            return;
        }

        $("#scholarshipModal h2").text("Edit Scholarship");

        $("#scholarship_id").val(sch.scholarship_id);
        $("#scholarship_name").val(sch.scholarship_name);
        $("#description").val(sch.description);
        $("#min_gpa").val(sch.min_gpa);
        $("#max_gpa").val(sch.max_gpa);
        $("#slots_available").val(sch.slots_available);
        $("#amount").val(sch.amount);
        $("#start_date").val(sch.start_date);
        $("#end_date").val(sch.end_date);

        $("#scholarshipModal").fadeIn();
    });
}

// ADD / UPDATE FORM SUBMIT
$(document).on("submit", "#scholarshipForm", function(e) {
    e.preventDefault();
    let scholarship_id = $("#scholarship_id").val();
    let url = scholarship_id === "" ? "scholarshipAdd.php" : "scholarshipEdit.php";

    $.ajax({
        url: url,
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {
            response = response.trim();
            if (response === "success") {
                closeModal();
                showPopNotif(
                    scholarship_id === "" ? "Scholarship added!" : "Scholarship updated!",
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

// DELETE SCHOLARSHIP
function deleteScholarship(scholarship_id) {
    $("#delete_scholarship_id").val(scholarship_id);
    $("#deleteModal").fadeIn();
}

function closeDeleteModal() {
    $("#deleteModal").fadeOut();
}

function confirmDeleteScholarship() {
    let scholarship_id = $("#delete_scholarship_id").val();
    $.ajax({
        url: "scholarshipDelete.php",
        type: "POST",
        data: { scholarship_id: scholarship_id },
        success: function(response) {
            response = response.trim();
            if (response === "success") {
                closeDeleteModal();
                showPopNotif("Scholarship deleted successfully!", "success");
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showPopNotif("Error: " + response, "error");
            }
        }
    });
}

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


// ---------------------------------------FILTER AND SEARCH-------------------------------------------
// SEARCH FUNCTION
function liveSearchTable() {
    var input = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table = document.getElementById('scholarshipsTable');
    var rows = table.getElementsByTagName('tr');
    var found = 0;
    
    for (var i = 1; i < rows.length; i++) {
        var name = rows[i].getElementsByTagName('td')[1];
        if (name) {
            var text = name.textContent || name.innerText;
            if (text.toUpperCase().indexOf(filter) > -1) {
                rows[i].style.display = '';
                found++;
            } else {
                rows[i].style.display = 'none';
            }
        }
    }
    
    var noRow = document.getElementById('noResult');
    if (found == 0 && filter != '') {
        if (!noRow) {
            var newRow = table.insertRow();
            newRow.id = 'noResult';
            var colCount = document.querySelectorAll('#scholarshipsTable th').length;
            var newCell = newRow.insertCell(0);
            newCell.colSpan = colCount;
            newCell.style.textAlign = 'center';
            newCell.style.padding = '20px';
            newCell.innerHTML = 'No scholarship found';
        }
    } else {
        if (noRow) {
            noRow.remove();
        }
    }
}

function filterButton(event) {
    if (event) event.stopPropagation(); 
    var dropdown = document.getElementById('filterDropdown');
    if (dropdown.style.display == 'block') {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
    }
}

function closeFilter() {
    document.getElementById('filterDropdown').style.display = 'none';
}

function clearAllFilters() {
    var checkboxes = document.querySelectorAll('#filterDropdown input[type="checkbox"]');
    checkboxes.forEach(function(checkbox) {
        checkbox.checked = false;
    });
}

function applyScholarshipFilter() {
    var sort = '';
    var status = '';
    var slots = '';
    
    if(document.querySelector('input[name="sort"]:checked')) {
        sort = document.querySelector('input[name="sort"]:checked').value;
    }
    if(document.querySelector('input[name="status"]:checked')) {
        status = document.querySelector('input[name="status"]:checked').value;
    }
    if(document.querySelector('input[name="slots"]:checked')) {
        slots = document.querySelector('input[name="slots"]:checked').value;
    }
    
    var url = 'scholarship.php?';
    if(sort) url += 'sort=' + sort + '&';
    if(status) url += 'status=' + status + '&';
    if(slots) url += 'slots=' + slots;
    
    window.location.href = url;
}

// close filter dropdown when clicking outside
$(document).click(function(event) {
    // Ignore clicks that originated from inside the filter container (button, dropdown, etc.)
    if (!$(event.target).closest('.filter-container').length) {
        var dropdown = document.getElementById('filterDropdown');
        if (dropdown && dropdown.style.display === 'block') {
            dropdown.style.display = 'none';
        }
    }
});