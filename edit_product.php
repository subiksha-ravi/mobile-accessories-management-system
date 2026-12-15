
<?php
include 'auth.php';
include 'db.php';

$message = "";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = (int) $_GET['id'];

// Fetch existing product
$stmt = mysqli_prepare($conn, "SELECT * FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$product) {
    die("Product not found.");
}

// Update product
if (isset($_POST['update_product'])) {

    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $brand = trim($_POST['brand']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];
    $description = trim($_POST['description']);

    if (
        $product_name === "" ||
        $category === "" ||
        $brand === "" ||
        !is_numeric($price) ||
        $price < 0 ||
        !preg_match('/^\d+$/', $quantity)
    ) {
        $message = "invalid";
    } else {

        $image_name = $product['image'];
        $new_image_uploaded = false;

        // Check whether a new image was selected
        if (
            isset($_FILES['image']) &&
            $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
                $message = "image_error";
            } else {

                $allowed_types = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                $file_type = mime_content_type($_FILES['image']['tmp_name']);

                if (
                    !in_array($file_type, $allowed_types) ||
                    $_FILES['image']['size'] > 5 * 1024 * 1024
                ) {
                    $message = "image_invalid";
                } else {

                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/webp' => 'webp'
                    ];

                    $extension = $extensions[$file_type];

                    $new_image_name = uniqid('product_', true) . '.' . $extension;
                    $upload_path = 'uploads/' . $new_image_name;

                    if (move_uploaded_file(
                        $_FILES['image']['tmp_name'],
                        $upload_path
                    )) {
                        $image_name = $new_image_name;
                        $new_image_uploaded = true;
                    } else {
                        $message = "upload_error";
                    }
                }
            }
        }

        if ($message === "") {

            $update = mysqli_prepare(
                $conn,
                "UPDATE products
                 SET product_name = ?,
                     category = ?,
                     brand = ?,
                     price = ?,
                     quantity = ?,
                     description = ?,
                     image = ?
                 WHERE id = ?"
            );

            mysqli_stmt_bind_param(
                $update,
                "sssdissi",
                $product_name,
                $category,
                $brand,
                $price,
                $quantity,
                $description,
                $image_name,
                $id
            );

            if (mysqli_stmt_execute($update)) {

                // Delete old image only after successful update
                if (
                    $new_image_uploaded &&
                    !empty($product['image'])
                ) {
                    $old_image_path = 'uploads/' . $product['image'];

                    if (is_file($old_image_path)) {
                        unlink($old_image_path);
                    }
                }

                mysqli_stmt_close($update);

                header("Location: products.php?updated=1");
                exit();

            } else {

                if ($new_image_uploaded) {
                    unlink('uploads/' . $image_name);
                }

                $message = "error";
            }

            mysqli_stmt_close($update);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Product - Subi Mobile Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            Subi Mobile Accessories
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="products.php">Products</a>
            <a class="nav-link" href="add_product.php">Add Product</a>
            <a class="nav-link" href="logout.php">Logout</a>
        </div>

    </div>
</nav>

<div class="container">

    <h2 class="page-title">Edit Product</h2>

    <div class="form-container mx-auto" style="max-width:750px;">

        <?php if ($message === "invalid") { ?>
            <div class="alert alert-warning">
                Please enter valid product details.
            </div>
        <?php } elseif ($message === "image_error") { ?>
            <div class="alert alert-warning">
                There was a problem uploading the image.
            </div>
        <?php } elseif ($message === "image_invalid") { ?>
            <div class="alert alert-warning">
                Only JPG, PNG and WEBP images up to 5 MB are allowed.
            </div>
        <?php } elseif ($message === "upload_error") { ?>
            <div class="alert alert-danger">
                Image upload failed.
            </div>
        <?php } elseif ($message === "error") { ?>
            <div class="alert alert-danger">
                Unable to update product.
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="product_name"
                       class="form-control"
                       maxlength="100"
                       value="<?php echo htmlspecialchars($product['product_name']); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>

                <select name="category" class="form-select" required>
                    <?php
                    $categories = [
                        "Mobile Cases",
                        "Chargers",
                        "Earphones",
                        "Headphones",
                        "Screen Protectors",
                        "Power Banks",
                        "Cables",
                        "Other Accessories"
                    ];

                    foreach ($categories as $cat) {
                        $selected = ($product['category'] === $cat)
                            ? "selected"
                            : "";

                        echo '<option value="' .
                            htmlspecialchars($cat) . '" ' .
                            $selected . '>' .
                            htmlspecialchars($cat) .
                            '</option>';
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Brand</label>
                <input type="text"
                       name="brand"
                       class="form-control"
                       maxlength="50"
                       value="<?php echo htmlspecialchars($product['brand']); ?>"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number"
                           name="price"
                           class="form-control"
                           min="0"
                           step="0.01"
                           value="<?php echo htmlspecialchars($product['price']); ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number"
                           name="quantity"
                           class="form-control"
                           min="0"
                           step="1"
                           value="<?php echo htmlspecialchars($product['quantity']); ?>"
                           required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>

                <?php if (!empty($product['image'])) { ?>
                    <img src="uploads/<?php echo rawurlencode($product['image']); ?>"
                         alt="Product Image"
                         style="width:140px; height:140px; object-fit:contain;">
                <?php } else { ?>
                    <p>No image available.</p>
                <?php } ?>
            </div>

            <div class="mb-3">
                <label class="form-label">Change Image (Optional)</label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <small class="text-secondary">
                    Leave empty to keep the current image.
                    Maximum size: 5 MB.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>

                <textarea name="description"
                          class="form-control"
                          rows="4"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <button type="submit"
                    name="update_product"
                    class="btn btn-primary">
                Update Product
            </button>

            <a href="products.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>
</div>

<footer>
    <p class="mb-0">
        © 2026 Subi Mobile Accessories Management System
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
