<?php
// Student home page (target of the redirection of check_login.php)
// Implemented by: Kermiche Wassim Abdelghani (A3)

session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Student</title>
</head>
<body>
<?php
if (isset($_GET["error"])) {
    echo "<p>Access denied: you are not allowed to open that page.</p>";
}
echo "<h1>Welcome student " . htmlspecialchars($_SESSION["username"]) . "</h1>";
?>

<p><a href="logout.php">Log out</a></p>
</body>
</html>
