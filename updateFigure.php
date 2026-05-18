<?php

include "db.php";

$id=$_GET['id'];

$stmt=$conn->prepare(
"SELECT * FROM actionfigures
WHERE figure_id=?"
);

$stmt->execute([$id]);

$row=$stmt->fetch();

if(isset($_POST['update']))
{

$sql=$conn->prepare(
"UPDATE actionfigures
SET

figure_name=?,
anime_series=?,
price=?,
quantity=?

WHERE figure_id=?"
);

$sql->execute([

htmlspecialchars($_POST['figure_name'], ENT_QUOTES, 'UTF-8'),

htmlspecialchars($_POST['anime_series'], ENT_QUOTES, 'UTF-8'),

$_POST['price'],

$_POST['quantity'],

$_POST['id']

]);

header("Location:index.php");

exit();

}

?>

<!DOCTYPE html>

<html>

<head>

<link rel="stylesheet"
href="style.css">

<title>Update Figure</title>

</head>

<body>

<h1>Update Action Figure</h1>

<form method="POST">

<input
type="hidden"
name="id"
value="<?= htmlspecialchars($row['figure_id']) ?>">

Figure Name:

<input
type="text"
name="figure_name"
value="<?= htmlspecialchars($row['figure_name']) ?>"
required>

Anime Series:

<input
type="text"
name="anime_series"
value="<?= htmlspecialchars($row['anime_series']) ?>"
required>

Price:

<input
type="number"
step=".01"
name="price"
value="<?= htmlspecialchars($row['price']) ?>"
required>

Quantity:

<input
type="number"
name="quantity"
value="<?= htmlspecialchars($row['quantity']) ?>"
required>

<input
type="submit"
name="update"
value="Update Figure">

</form>

</body>

</html>