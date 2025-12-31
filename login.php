
<html>
<style>
form {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

label {display: block;}

input[type=text], select {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}
input[type=password],
select {
  width: 100%;                                 
  padding: 12px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}




input[type=submit] {
  width: 100%;
  background-color: #81e184ff;
  color: white;
  padding: 14px;
  margin: 8px 0;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}


</style>
</html>







<?php 
$server = "localhost";
$username = "root";
$pass = "";
$db = "uni";

$con = mysqli_connect($server, $username, $pass,$db);
if(!$con){
    die("Not connected " . mysqli_connect_error());
}

$farriin = "";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["user"];
    $password = $_POST["password"];

    $sual = "SELECT * FROM users where username='$username'";
    $natiijo = mysqli_query($con, $sual);

    if(mysqli_num_rows($natiijo) == 1){
        $layn = mysqli_fetch_assoc($natiijo);
    
    if ($password === $layn["password"]){
        $_SESSION["username"] = $layn["username"];
        header("Location: index1.php");
        exit();
        
    }else {    
        $farriin =  "Waa khalad password ku"; 
}
}
else{
    $farriin = "Username ma jiro";}
}

?>
<html>
<form method="POST" action="">
    Username: <input type="text" name="user"> <br>  <br>
    Password: <input type="password" name="password"> <br> <br>
    <input type="Submit" value="Login">
</form>
<p>  <?php echo $farriin ?>  </p>
</html>