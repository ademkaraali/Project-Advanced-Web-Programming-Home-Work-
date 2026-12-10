<?php
// Implemented by: Ibrir Abderraouf (A3)

session_start();
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "prof") {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Professor</title>
</head>
<body>
<?php
if (isset($_GET["error"])) {
    echo "<p>Access denied: you are not allowed to open that page.</p>";
}
echo "<h1>Welcome prof " . htmlspecialchars($_SESSION["username"]) . "</h1>";
?>
<p><a href="professor_session.php">Open the attendance session page</a></p>
<p><a href="logout.php">Log out</a></p>
</body>
</html>
