
<?php
include 'db.php';

echo "<h2>Connected Database: " . mysqli_real_escape_string($conn, mysqli_fetch_row(mysqli_query($conn, "SELECT DATABASE()"))[0]) . "</h2>";

$result = mysqli_query($conn, "SHOW COLUMNS FROM products");

while ($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . "<br>";
}
?>
