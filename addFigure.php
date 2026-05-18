<?php

include "db.php";

$sellers=$conn->query(
"SELECT * FROM toyseller"
);

?>

<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<h1>Add Action Figure</h1>

<form action=
"insertFigure.php"
method="POST">

Seller:

<select
name="seller_id">

<?php

while(
$row=
$sellers->fetch()
)
{

?>

<option value=
"<?= $row['seller_id']?>">

<?= $row['seller_name']?>

</option>

<?php
}
?>

</select>

Figure Name:

<input
type="text"
name="figure_name"
required>

Anime Series:

<input
type="text"
name="anime_series"
required>

Price:

<input
type="number"
step=".01"
name="price"
required>

Quantity:

<input
type="number"
name="quantity"
required>

<input
type="submit"
value="Save Figure">

</form>

</body>

</html>