
<?php
include 'auth.php';
include 'db.php';

$message = "";

if (isset($_POST['add_product'])) {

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
    } elseif (
        !isset($_FILES['image']) ||
        $_FILES['image']['error'] !== UPLOAD_ERR_OK
    ) {
        $message = "image_error";
    } else {

        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        $file_type = mime_content_type($_FILES['image']['tmp_name']);

        if (
            !in_array($file_type, $allowed_types) ||
            $_FILES['image']['size'] > 5 * 1024 * 1024
        ) {
            $message = "image_invalid";
        } else {

            $extension = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ][$file_type];

            $image_name = uniqid('product_', true) . '.' . $extension;
            $upload_path = 'uploads/' . $image_name;

            if (move_uploaded_file(
                $_FILES['image']['tmp_name'],
                $upload_path
            )) {

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO products
                    (product_name, category, brand, price, quantity, description, image)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssdiss",
                    $product_name,
                    $category,
                    $brand,
                    $price,
                    $quantity,
                    $description,
                    $image_name
                );

                if (mysqli_stmt_execute($stmt)) {
                    $message = "success";
                } else {
                    unlink($upload_path);
                    $message = "error";
                }

                mysqli_stmt_close($stmt);

            } else {
                $message = "upload_error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product - Subi Mobile Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            Subi Mobile Accessories
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="products.php">Products</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="add_product.php">Add Product</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="stock.php">Stock</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="search.php">Search</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>
        </div>

    </div>
</nav>

<div class="container">

    <h2 class="page-title">Add New Product</h2>

    <div class="form-container mx-auto" style="max-width: 750px;">

        <?php if ($message === "success") { ?>
            <div class="alert alert-success">
                Product added successfully!
                <a href="products.php">View Products</a>
            </div>
        <?php } elseif ($message === "invalid") { ?>
            <div class="alert alert-warning">
                Please enter valid product details.
            </div>
        <?php } elseif ($message === "image_error") { ?>
            <div class="alert alert-warning">
                Please select a product image.
            </div>
        <?php } elseif ($message === "image_invalid") { ?>
            <div class="alert alert-warning">
                Only JPG, PNG and WEBP images up to 5 MB are allowed.
            </div>
        <?php } elseif ($message === "upload_error") { ?>
            <div class="alert alert-danger">
                Image upload failed. Please try again.
            </div>
        <?php } elseif ($message === "error") { ?>
            <div class="alert alert-danger">
                Unable to save product. Please try again.
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="product_name"
                       class="form-control" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-select" required>
                    <option value="">Select Category</option>
                    <option value="Mobile Cases">Mobile Cases</option>
                    <option value="Chargers">Chargers</option>
                    <option value="Earphones">Earphones</option>
                    <option value="Headphones">Headphones</option>
                    <option value="Screen Protectors">Screen Protectors</option>
                    <option value="Power Banks">Power Banks</option>
                    <option value="Cables">Cables</option>
                    <option value="Other Accessories">Other Accessories</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Brand</label>
                <input type="text" name="brand"
                       class="form-control" maxlength="50" required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Price (₹)</label>
                    <input type="number" name="price"
                           class="form-control" min="0"
                           step="0.01" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantity</label>
                    <input type="number" name="quantity"
                           class="form-control" min="0"
                           step="1" required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Product Image</label>
                <input type="file" name="image"
                       class="form-control"
                       accept=".jpg,.jpeg,.png,.webp" required>
                <small class="text-secondary">
                    JPG, PNG or WEBP. Maximum size: 5 MB.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"></textarea>
            </div>

            <button type="submit" name="add_product"
                    class="btn btn-primary">
                Add Product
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
