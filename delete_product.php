
<?php
include 'auth.php';
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$id = (int) $_GET['id'];

// Get product image before deleting
$stmt = mysqli_prepare(
    $conn,
    "SELECT image FROM products WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if ($product) {

    // Delete product from database
    $delete = mysqli_prepare(
        $conn,
        "DELETE FROM products WHERE id = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $id);

    if (mysqli_stmt_execute($delete)) {

        // Delete uploaded image
        if (!empty($product['image'])) {

            $image_path = 'uploads/' . basename($product['image']);

            if (is_file($image_path)) {
                unlink($image_path);
            }
        }

        mysqli_stmt_close($delete);

        header("Location: products.php?deleted=1");
        exit();

    } else {
        mysqli_stmt_close($delete);
        die("Unable to delete product.");
    }
}

header("Location: products.php");
exit();
?>
