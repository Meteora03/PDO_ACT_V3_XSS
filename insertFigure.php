<?php

session_start();

include "db.php";

$added_by = htmlspecialchars(
$_SESSION['user'],
ENT_QUOTES,
'UTF-8'
);

$sql=$conn->prepare(

"INSERT INTO actionfigures

(seller_id,
figure_name,
anime_series,
price,
quantity,
added_by)

VALUES(?,?,?,?,?,?)"

);

$sql->execute([

$_POST['seller_id'],

htmlspecialchars(
$_POST['figure_name'],
ENT_QUOTES,
'UTF-8'
),

htmlspecialchars(
$_POST['anime_series'],
ENT_QUOTES,
'UTF-8'
),

$_POST['price'],

$_POST['quantity'],

$added_by

]);

header("Location:index.php");

?>