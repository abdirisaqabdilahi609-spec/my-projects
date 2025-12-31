<?php
include "db.php";

$id = $_POST["id"];
$Name = $_POST["name"];
$Email = $_POST["email"];
$Age = $_POST["age"];

mysqli_query($connect, "UPDATE ani SET name='$Name', email='$Email', age='$Age' WHERE id=$id");
header("Location: index1.php");
?>