<?php
$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'box';

$connect  = mysqli_connect($servername, $username, $password, $dbname);

if(!$connect){
    die("not connect:" . mysqli_connect_error());
}else {
    echo "connected seccessfully";
}
?>