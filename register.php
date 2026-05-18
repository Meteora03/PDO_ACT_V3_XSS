<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet" href="style.css">

<title>Register</title>

</head>

<body>

<h1>User Registration</h1>

<form action="processRegister.php" method="POST">

First Name:
<input type="text" name="first_name" required>

Last Name:
<input type="text" name="last_name" required>

Username:
<input type="text" name="username" required>

Password:
<input type="password" name="password" required>

<input type="submit" value="Register">

</form>

<a href="login.php">Already have an account? Login</a>

</body>

</html>