<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($connect, "SELECT * FROM ani WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<h2>Update Record</h2>

<form method="POST" action="update.php">
    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $data['Name']; ?>"><br><br>
    Email: <input type="text" name="email" value="<?php echo $data['email']; ?>"><br><br>
    Age: <input type="number" name="age" value="<?php echo $data['Age']; ?>"><br><br>
    <button type="submit">Update</button>
</form>