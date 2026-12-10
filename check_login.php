<?php
// Tutorial 4 - Exercise 4: check_login.php

// Implemented by: Kara Ali Adem (A3)

session_start();

if (!isset($_POST["username"]) || !isset($_POST["password"])) {
    header("Location: login.php");
    exit();
}

require_once("database.php");

$strUsername = $_POST["username"];
$strPassword = $_POST["password"];

$dbRecords = mysqli_query($dbLocalhost, "SELECT * FROM user_account WHERE username='$strUsername'")
    or die("Problem reading table: " . mysqli_error($dbLocalhost));

$booLogin = false;
if (mysqli_num_rows($dbRecords) == 1) {
    $arrRecord = mysqli_fetch_assoc($dbRecords);
    if (password_verify($strPassword, $arrRecord["password"])) {
        $booLogin = true;
    }
}

if ($booLogin) {
    session_regenerate_id(true);
    $_SESSION["user_id"] = $arrRecord["user_id"];
    $_SESSION["username"] = $arrRecord["username"];
    $_SESSION["role"] = $arrRecord["role"];

    if ($arrRecord["role"] == "student") {
        header("Location: student.php");
    } elseif ($arrRecord["role"] == "prof") {
        header("Location: professor.php");
    } elseif ($arrRecord["role"] == "admin") {
        header("Location: admin.php");
    } else {
        header("Location: login.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login failed</title>
</head>
<body>
<h3>Login incorrect!</h3>
<p>The username or the password is wrong.</p>
<p><a href="login.php">Try again</a></p>
</body>
</html>
