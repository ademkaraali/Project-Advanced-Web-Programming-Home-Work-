<?php
// Tutorial 4 - Exercise 5: professor_session.php
// Implemented by: Ibrir Abderraouf (A3)
//  PART A: access control 

session_start();

if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["role"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "prof") {

    if ($_SESSION["role"] == "student") {
        header("Location: student.php?error=denied");
    } elseif ($_SESSION["role"] == "admin") {
        header("Location: admin.php?error=denied");
    } else {
        header("Location: login.php");
    }
    exit();
}

//  PART B: attendance table 

require_once("database.php");

$intSessionId = 1;

$arrStudents = array(
    1 => array("Benali", "Amine"),
    2 => array("Haddad", "Sara"),
    3 => array("Khelifi", "Yacine"),
    4 => array("Mansouri", "Lina"),
    5 => array("Bouzid", "Omar")
);

$arrSaved = array();
$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM session_attendance WHERE session_id='$intSessionId'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));
while ($arrRecord = mysqli_fetch_assoc($dbRecords)) {
    $arrSaved[$arrRecord["student_id"]] = $arrRecord;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Session page</title>
<script type="text/javascript" src="jquery.min.js"></script>
<script type="text/javascript" src="attendance_ajax.js"></script>
</head>
<body>

<h2>Attendance session</h2>
<p>Logged in as professor: <?php echo htmlspecialchars($_SESSION["username"]); ?>
 - <a href="professor.php">Home</a> - <a href="logout.php">Log out</a></p>

<input type="hidden" id="sessionId" value="<?php echo $intSessionId; ?>"/>

<table border="1">
<tr>
  <th>Last name</th><th>First name</th><th>Present</th><th>Participated</th>
</tr>
<?php
foreach ($arrStudents as $intId => $arrStudent) {
    $strPresent = "";
    $strParticipated = "";
    if (isset($arrSaved[$intId])) {
        if ($arrSaved[$intId]["present"] == 1) {
            $strPresent = " checked";
        }
        if ($arrSaved[$intId]["participated"] == 1) {
            $strParticipated = " checked";
        }
    }
    echo "<tr>";
    echo "<td>" . $arrStudent[0] . "</td><td>" . $arrStudent[1] . "</td>";
    echo "<td><input type=\"checkbox\" class=\"presence\" id=\"present_$intId\" data-student=\"$intId\"$strPresent/></td>";
    echo "<td><input type=\"checkbox\" class=\"participation\" id=\"participated_$intId\" data-student=\"$intId\"$strParticipated/></td>";
    echo "</tr>\n";
}
?>
</table>

<div id="saveMessage"></div>

</body>
</html>
