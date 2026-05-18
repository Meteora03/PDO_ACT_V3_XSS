<?php
include "db.php";
?>

<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<h1>Add Seller</h1>

<form action="insertSeller.php"
method="POST">

Seller Name:

<input type="text"
name="seller_name"
required>

Contact:

<input type="text"
name="contact"
required>

<input
type="submit"
value="Save Seller">

</form>

</body>

</html>