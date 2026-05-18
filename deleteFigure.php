<?php

include "db.php";

$id=$_GET['id'];

$sql=$conn->prepare(
"DELETE FROM actionfigures
WHERE figure_id=?"
);

$sql->execute([$id]);

header("Location:index.php");

?>