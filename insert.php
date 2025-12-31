<?php
include "db.php";
$Name = $_POST["name"];
$Email = $_POST["email"];
$Age = $_POST["age"];
mysqli_query($connect, "INSERT INTO ani (name, email, age) VALUES ('$Name', '$Email', '$Age')");
header("Location: index1.php");
?>
