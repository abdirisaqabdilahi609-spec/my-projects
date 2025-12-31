<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($connect, "DELETE FROM ani WHERE id=$id");
header("Location: index1.php");
?>