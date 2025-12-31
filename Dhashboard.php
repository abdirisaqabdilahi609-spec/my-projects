<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>
/* reset */
body{
    margin:0;
    font-family: Arial, sans-serif;
}


ul{
    list-style:none;
    margin:0;
    padding:0;
    background:black;
    width:220px;           
    height:100vh;       
    position:fixed;
    left:0;
    top:0;
}

ul li{
    float:none;           
}

ul li a{
    display:block;
    padding:15px;
    color:white;
    text-decoration:none;
    border-bottom:1px solid #333;
}

ul li a:hover{
    background:#333;
}

.active{
    background:#555;
}

/* CONTENT */
.content{
    margin-left:220px;    
    padding:20px;
    background:#f4f6f8;
    min-height:100vh;
}
</style>

</head>
<body>

<?php include "menu.php"; ?>





</body>
</html>
