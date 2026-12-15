<?php
include 'db.php';

echo "<h2>Database: " . mysqli_get_host_info($conn) . "</h2>";

$result = mysqli_query($conn, "SHOW CREATE TABLE products");

if (!$result) {
    die(mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);

echo "<pre>";
print_r($row);
echo "</pre>";
?>