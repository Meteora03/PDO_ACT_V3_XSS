<?php

include "db.php";

$password = $_POST['password'];

if(strlen($password) < 8)
{
    die("Password must be at least 8 characters.");
}

if(!preg_match('/[A-Z]/', $password))
{
    die("Password must contain at least one uppercase letter.");
}

if(!preg_match('/[a-z]/', $password))
{
    die("Password must contain at least one lowercase letter.");
}

if(!preg_match('/[0-9]/', $password))
{
    die("Password must contain at least one number.");
}

$hashedPassword = password_hash(
$password,
PASSWORD_DEFAULT
);

$sql = $conn->prepare(

"INSERT INTO users
(first_name,last_name,username,password)

VALUES(?,?,?,?)"

);

$sql->execute([

htmlspecialchars(
$_POST['first_name'],
ENT_QUOTES,
'UTF-8'
),

htmlspecialchars(
$_POST['last_name'],
ENT_QUOTES,
'UTF-8'
),

htmlspecialchars(
$_POST['username'],
ENT_QUOTES,
'UTF-8'
),

$hashedPassword

]);

header("Location: login.php");

?>