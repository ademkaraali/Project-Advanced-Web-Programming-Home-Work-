<?php
// Implemented by: Melissa Haciani (A3)

mysqli_report(MYSQLI_REPORT_OFF);

$dbSelected = false;
$dbLocalhost = @mysqli_connect("localhost", "root", "");
if ($dbLocalhost) {
    $dbSelected = @mysqli_select_db($dbLocalhost, "attendance");
}

if (!$dbSelected) {
    $dbLocalhost = @mysqli_connect("localhost", "root", "", "", 3308);
    if ($dbLocalhost) {
        $dbSelected = @mysqli_select_db($dbLocalhost, "attendance");
    }
}

if (!$dbSelected) {
    die("Could not open the attendance database (ports 3306 and 3308 tried). Start MySQL and import database.sql.");
}
