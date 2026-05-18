<?php

session_start();

include "db.php";

$added_by = $_SESSION['user'];

$sql=$conn->prepare(

"INSERT INTO toyseller
(seller_name,contact,added_by)

VALUES(?,?,?)"

);

$sql->execute([

$_POST['seller_name'],
$_POST['contact'],
$added_by

]);

header("Location:index.php");

?>