// Tutorial 3 - Exercise 7:

// Implemented by: Kermiche Wassim Abdelghani (A3)

//  PART A: events on the checkboxes 

$(document).ready(function() {

    $(".presence").change(function() {
        var intStudentId = $(this).attr("data-student");

        if (!$(this).is(":checked")) {
            $("#participated_" + intStudentId).prop("checked", false);
        }
        saveAttendance(intStudentId);
    });

    $(".participation").change(function() {
        var intStudentId = $(this).attr("data-student");

        if ($(this).is(":checked")) {
            $("#present_" + intStudentId).prop("checked", true);
        }
        saveAttendance(intStudentId);
    });

});

// ---------- PART B: the AJAX request ----------

function saveAttendance(intStudentId) {
    var intSessionId = $("#sessionId").val();
    var intPresent = 0;
    var intParticipated = 0;
    if ($("#present_" + intStudentId).is(":checked")) {
        intPresent = 1;
    }
    if ($("#participated_" + intStudentId).is(":checked")) {
        intParticipated = 1;
    }

    $("#saveMessage").html("<p>Saving...</p>");

    $.ajax({
        type: "POST",
        url: "save_attendance.php",
        data: {
            student_id: intStudentId,
            session_id: intSessionId,
            present: intPresent,
            participated: intParticipated
        },
        success: function(strResponse) {
            $("#saveMessage").html(strResponse);
        },
        error: function() {
            $("#saveMessage").html("<p>Error: the attendance was NOT saved.</p>");
        }
    });
}
