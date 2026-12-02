<?php
$host = "localhost";
$user = "tristan";
$password = "NewPassword123!";
$db_name ="forum";

try
{
    $conn = new PDO("mysql:host=$host;db_name=$db_name;", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e)
{
    die("Connection with database failed. Error: " . $e->getMessage());
}
?>