
function closeModal() {
    $(".modal").fadeOut();
}

// view student
function viewStudent(id) {
    $.ajax({
        url: "studentView.php",
        data: { id: id },
        success: function(response) {
            $("#viewStudentContent").html(response);
            $("#viewStudentModal").fadeIn();
        }
    });
}

//EDIT STUDENT
function editStudent(student_id) {
    $.get("studentEdit.php", { student_id: student_id }, function(response) {
        $("#editStudentContent").html(response);
        $("#editStudentModal").fadeIn();
    });
}

function submitEditStudent() {
    $.ajax({
        url: "studentEdit.php",
        type: "POST",
        data: $("#editStudentForm").serialize(),
        dataType: "json",
        success: function(response) {
            if (response.success) {
                closeModal();
                showPopNotif("Student updated successfully!", "success");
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

//DELETE STUDENT
function deleteStudent(student_id) {
    $("#delete_student_id").val(student_id);
    $("#deleteStudentModal").fadeIn();
}

function closeStudentDeleteModal() {
    $("#deleteStudentModal").fadeOut();
}

function confirmDeleteStudent() {
    let student_id = $("#delete_student_id").val();
    $.ajax({
        url: "studentDelete.php",
        type: "POST",
        data: { student_id: student_id },
        success: function(response) {
            response = response.trim();
            if (response === "success") {
                closeStudentDeleteModal();
                showPopNotif("Student deleted successfully!", "success");
                setTimeout(function() {
                    location.reload();
                }, 2000);
            } else {
                showPopNotif("Error: " + response, "error");
            }
        }
    });
}

//POP NOTIFICATION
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

//CLOSE MODAL (outside click / ESC)
$(document).ready(function() {

    $(window).click(function(event) {
        if ($(event.target).hasClass('modal')) {
            $(event.target).fadeOut();
        }
    });

    $(document).on("click", ".modal-content", function(event) {
        event.stopPropagation();
    });

    $(document).keydown(function(event) {
        if (event.key === "Escape") {
            $('.modal:visible').fadeOut();
        }
    });
});

//-------------------------------------------------LIVE SEARCH-------------------------------------------------
function liveSearchTable() {
    var input  = document.getElementById('searchInput');
    var filter = input.value.toUpperCase();
    var table  = document.getElementById('studentsTable');
    var rows   = table.getElementsByTagName('tr');
    var found  = 0;

    for (var i = 1; i < rows.length; i++) {
        var noCol    = rows[i].getElementsByTagName('td')[1]; // student no
        var nameCol  = rows[i].getElementsByTagName('td')[2]; // name
        var emailCol = rows[i].getElementsByTagName('td')[6]; // email

        var noText    = noCol    ? (noCol.textContent    || noCol.innerText)    : '';
        var nameText  = nameCol  ? (nameCol.textContent  || nameCol.innerText)  : '';
        var emailText = emailCol ? (emailCol.textContent || emailCol.innerText) : '';

        if (noText.toUpperCase().indexOf(filter)    > -1 ||
            nameText.toUpperCase().indexOf(filter)  > -1 ||
            emailText.toUpperCase().indexOf(filter) > -1) {
            rows[i].style.display = '';
            found++;
        } else {
            rows[i].style.display = 'none';
        }
    }

    var noRow = document.getElementById('noResult');
    if (found === 0 && filter !== '') {
        if (!noRow) {
            var newRow  = table.insertRow();
            newRow.id   = 'noResult';
            var newCell = newRow.insertCell(0);
            newCell.colSpan         = 8;
            newCell.style.textAlign = 'center';
            newCell.style.padding   = '20px';
            newCell.innerHTML       = 'No students found.';
        }
    } else {
        if (noRow) { noRow.remove(); }
    }
}

//-------------------------------------------------FILTER-------------------------------------------------
function filterButton() {
    var dropdown = document.getElementById('filterDropdown');
    dropdown.style.display = (dropdown.style.display === 'block') ? 'none' : 'block';
}

function closeFilter() {
    document.getElementById('filterDropdown').style.display = 'none';
}

function clearAllFilters() {
    document.querySelectorAll('#filterDropdown input[type="radio"]').forEach(function(r) {
        r.checked = false;
    });
}

function applyStudentFilter() {
    var course = document.querySelector('input[name="course"]:checked');
    var year   = document.querySelector('input[name="year"]:checked');

    var url = 'students.php?';
    if (course) url += 'course=' + course.value + '&';
    if (year)   url += 'year='   + year.value;

    window.location.href = url;
}