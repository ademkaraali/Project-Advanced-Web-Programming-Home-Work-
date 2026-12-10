<?php
// Tutorial 3 - Exercise 7
// Implemented by: Kara Ali Adem (A3)

session_start();

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "prof") {
    echo "<p>Not authorized. Please log in as a professor.</p>";
    exit();
}

if (!isset($_POST["student_id"]) || !isset($_POST["session_id"]) || !isset($_POST["present"]) || !isset($_POST["participated"])) {
    echo "<p>Missing data.</p>";
    exit();
}

require_once("database.php");

$intStudentId = (int)$_POST["student_id"];
$intSessionId = (int)$_POST["session_id"];
$intPresent = (int)$_POST["present"];
$intParticipated = (int)$_POST["participated"];

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM session_attendance WHERE student_id='$intStudentId' AND session_id='$intSessionId'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

if (mysqli_num_rows($dbRecords) == 0) {
    mysqli_query($dbLocalhost, "INSERT INTO session_attendance (student_id, session_id, present, participated) VALUES ('$intStudentId', '$intSessionId', '$intPresent', '$intParticipated')")
        or die("Problem inserting record: " . mysqli_error($dbLocalhost));
} else {
    mysqli_query($dbLocalhost, "UPDATE session_attendance SET present='$intPresent', participated='$intParticipated' WHERE student_id='$intStudentId' AND session_id='$intSessionId'")
        or die("Problem updating record: " . mysqli_error($dbLocalhost));
}

echo "<p>Attendance saved for student $intStudentId.</p>";
?>
