
<?php
include 'auth.php';
include 'db.php';

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products - Subi Mobile Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .product-image {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: #f4f8fc;
            border-radius: 10px;
            padding: 5px;
        }

        .table th {
            white-space: nowrap;
        }
    </style>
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

    <h2 class="page-title">Product Management</h2>

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <p class="text-secondary mb-0">
            View and manage all your mobile accessories.
        </p>

        <a href="add_product.php" class="btn btn-primary">
            + Add New Product
        </a>

    </div>

    <?php if (isset($_GET['deleted'])) { ?>
        <div class="alert alert-success">
            Product deleted successfully!
        </div>
    <?php } ?>

    <?php if (isset($_GET['updated'])) { ?>
        <div class="alert alert-success">
            Product updated successfully!
        </div>
    <?php } ?>

    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                    <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td><?php echo $product['id']; ?></td>

                            <td>
                                <?php if (!empty($product['image']) && is_file("uploads/" . basename($product['image']))) { ?>

                                    <img
                                        src="uploads/<?php echo htmlspecialchars(basename($product['image'])); ?>"
                                        class="product-image"
                                        alt="Product Image">

                                <?php } else { ?>

                                    <span class="text-secondary">No image</span>

                                <?php } ?>
                            </td>

                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>

                            <td><?php echo htmlspecialchars($product['category']); ?></td>

                            <td><?php echo htmlspecialchars($product['brand']); ?></td>

                            <td>₹<?php echo number_format((float)$product['price'], 2); ?></td>

                            <td><?php echo $product['quantity']; ?></td>

                            <td><?php echo htmlspecialchars($product['description'] ?? ''); ?></td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>"
                                       class="btn btn-sm btn-primary">
                                        Edit
                                    </a>

                                    <form method="GET"
                                          action="delete_product.php"
                                          onsubmit="return confirm('Are you sure you want to delete this product?');">

                                        <input type="hidden"
                                               name="id"
                                               value="<?php echo $product['id']; ?>">

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="9" class="text-center text-secondary py-4">
                            No products available. Click Add New Product to get started.
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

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
