<?php
include "db.php";
?>

<h2>Search</h2>

<form method="POST">
    Search:
    <input type="text" name="raadi">
    <br><br>
    <input type="submit" value="Raadi">
</form>

<?php
if (isset($_POST['raadi'])) {

    $raadisuaal = $_POST['raadi'];
    $xidhiidh = mysqli_real_escape_string($connect, $raadisuaal);

    $sual = "SELECT * FROM ani 
             WHERE id LIKE '%$xidhiidh%' 
             OR Name LIKE '%$xidhiidh%' 
             OR email LIKE '%$xidhiidh%' 
             OR Age LIKE '%$xidhiidh%'";

    $result = mysqli_query($connect, $sual);

    if (mysqli_num_rows($result) > 0) {
        echo "<h3>NATIIJADA RAADINTA:</h3>";
        echo "<table border='1' cellpadding='8'>";
        echo "<tr>
                <th>ID</th>
                <th>Magac</th>
                <th>Email</th>
                <th>Age</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['Name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['Age']."</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "<p>xog lama helin: <b>".htmlspecialchars($raadisuaal)."</b></p>";
    }
}
?>
