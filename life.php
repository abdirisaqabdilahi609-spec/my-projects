<html>
<head>
<style>
form{
  border-radius:15px;
  background-color:lightblue;  
  padding: 10px;
  margin: 2px;
}
label{
    display: block;
}
Button[type=Submit]{
    color: black;
    background-color:red;
    margin-left: 50px;
    border-radius: 10px;
    width:50%;
}
Button[type=Submit]:hover{
background-color: green;
color:white;

}
input[type=text]{
    background-color: green;
    border: 2px solid black;
    border-radius: 8px;
    height: 35px;;
    width: 50%;
}
table{
width:100%;
}
th{
background-color:blue;
color:white;
}
td{
background-color:powderblue;
color:black;
}
</style>
</head>

<?php include "db.php"; ?>


<!-- CRUD MENU -->
<h3>
    <a href="index.php">Create</a> |
    <a href="index.php">Read</a> |
    <a href="index.php">Update</a> |
    <a href="index.php">Delete</a>
</h3>

<!-- CREATE FORM -->
<h2>Create (Add New Record)</h2>

<form method="POST" action="insert.php">
    <lable> Name: </lable> <input type="text" name="name"><br><br>
    <lable> Email </lable><input type="text" name="email"><br><br>
    <lable> Age </lable><input type="text" name="age"><br><br>
    <button type="submit">Save</button>
</form>


<hr>

<!-- READ (LIST RECORDS) -->
<h2>Read (All Records)</h2>

<?php
$result = mysqli_query($connect, "SELECT * FROM ani");

echo "<table border='1' cellpadding='10'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Action</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['Name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['Age']."</td>";
    echo "<td>
            <a href='edit.php?id=".$row['id']."'>Update</a> |
            <a href='delete.php?id=".$row['id']."'>Delete</a>
          </td>";
    echo "</tr>";
}

echo "</table>";
?>
</html>