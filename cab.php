<?php
include "db.php";


?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
/* RESET */
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f4f6f8;
}

/* SIDEBAR MENU */
.sidebar{
    width:220px;
    height:100vh;
    background:black;
    position:fixed;
    left:0;
    top:0;
}

.sidebar ul{
    list-style:none;
    margin:0;
    padding:0;
}

.sidebar ul li a{
    display:block;
    padding:15px;
    color:white;
    text-decoration:none;
    border-bottom:1px solid #333;
}

.sidebar ul li a:hover{
    background:#333;
}

.active{
    background:#555;
}

/* CONTENT */
.content{
    margin-left:220px;
    padding:20px;
}

/* FORM STYLE */
form{
    background:#fff;
    width:320px;
    padding:30px;
    border-radius:8px;
    box-shadow:0 0 10px #999;
}

input{
    width:100%;
    padding:8px;
    border:2px solid blue;
    border-radius:5px;
}

button{
    background:blue;
    color:white;
    padding:10px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    width:100%;
}

button:hover{
    background:green;
}
</style>
</head>

<body>

<!-- MENU -->
<div class="sidebar">
    <ul>
        <li><a href="dashboard.php" class="active">Dashboard</a></li>
        <li><a href="index.php">Register</a></li>
        <li><a href="search.php">Search</a></li>
        <li><a href="Logout.php">Logout</a></li>
    </ul>


</div>


<div class="content">
<?php
if (isset($_GET['page'])) {

    if ($_GET['page'] == "search") {
        include "search.php";
    }

} else {
    echo "<h2>Ku soo dhawoow Dashboard</h2>";
}
?>





<h2>Register Record</h2>

<form method="POST" action="insert.php">
    ID:
    <input type="text" name="id"><br><br>

    Name:
    <input type="text" name="Name"><br><br>

    Email:
    <input type="text" name="email"><br><br>

    Age:
    <input type="text" name="Age"><br><br>

    <button type="submit">Save</button>
</form>

</div>

</body>
</html>
