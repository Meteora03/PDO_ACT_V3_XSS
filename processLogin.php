<?php

session_start();

include "db.php";

$sql = $conn->prepare(
"SELECT * FROM users
WHERE username=?"
);

$sql->execute([
$_POST['username']
]);

$user = $sql->fetch();

if(
$user &&
password_verify(
$_POST['password'],
$user['password']
)
)
{

$_SESSION['user'] =
$user['username'];

header("Location:index.php");

}
else
{

echo "Invalid Login";

}

?>