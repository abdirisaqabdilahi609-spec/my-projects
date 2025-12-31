<html>
<head>
<style>
ul {
    list-style: none;
    margin: 0;
    padding: 0;
    background: black;
    overflow: hidden;
}

ul li {
    float: left;
}

ul li a {
    display: block;
    padding: 12px 18px;
    text-decoration: none;
    color: white;   /* qoraalka white */
}

ul li a:hover {
    background: #333;
}

.active {
    background: #555;
}
</style>
</head>

<body>
<ul>
    <li><a href="index1.php" class="active">Home</a></li>
    <li><a href="index1.php">Register</a></li>
    <li><a href="search.php">Search</a></li>
    <li><a href="Logout.php">Logout</a></li>
</ul>
</body>
</html>
