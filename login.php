<!DOCTYPE html>
<!-- Implemented by: Mekimene Sara (A4) -->
<html>
<head>
<meta charset="utf-8">
<title>Login</title>
</head>
<body>
<!-- Tutorial 4 - Exercise 4: login form -->

<h2>Login</h2>

<form action="check_login.php" method="post">
<p>
<label for="username">Username: </label>
<input type="text" name="username" id="username" required/>
</p>
<p>
<label for="password">Password: </label>
<input type="password" name="password" id="password" required/>
</p>
<p>
<input type="submit" name="submit" value="Login"/>
</p>
</form>

</body>
</html>
