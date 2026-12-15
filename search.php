
<?php
include 'auth.php';
include 'db.php';

$search = "";
$result = null;

if (isset($_GET['search'])) {

    $search = trim($_GET['search']);

    if ($search !== "") {

        $search_value = "%" . $search . "%";

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM products
             WHERE product_name LIKE ?
             OR category LIKE ?
             OR brand LIKE ?
             ORDER BY id DESC"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $search_value,
            $search_value,
            $search_value
        );

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Search Products - Subi Mobile Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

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
    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            Subi Mobile Accessories
        </a>

        <button class="navbar-toggler"
                type="button"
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

    <h2 class="page-title">Search Products</h2>

    <p class="text-secondary mb-4">
        Search accessories by product name, category or brand.
    </p>

    <div class="form-container mx-auto mb-5"
         style="max-width:750px;">

        <form method="GET">

            <div class="input-group">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Enter product name, category or brand"
                       value="<?php echo htmlspecialchars($search); ?>"
                       required>

                <button type="submit"
                        class="btn btn-primary">
                    Search
                </button>

            </div>

        </form>

    </div>

    <?php if ($search !== "") { ?>

        <h4 class="mb-3">
            Search Results for:
            <?php echo htmlspecialchars($search); ?>
        </h4>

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
                        </tr>

                    </thead>

                    <tbody>

                    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                        <?php while ($product = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $product['id']; ?>
                                </td>

                                <td>

                                    <?php if (
                                        !empty($product['image']) &&
                                        is_file("uploads/" . basename($product['image']))
                                    ) { ?>

                                        <img
                                            src="uploads/<?php echo htmlspecialchars(basename($product['image'])); ?>"
                                            class="product-image"
                                            alt="Product Image">

                                    <?php } else { ?>

                                        <span class="text-secondary">
                                            No image
                                        </span>

                                    <?php } ?>

                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product['product_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product['brand']); ?>
                                </td>

                                <td>
                                    ₹<?php echo number_format((float)$product['price'], 2); ?>
                                </td>

                                <td>
                                    <?php echo $product['quantity']; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="7"
                                class="text-center text-secondary py-4">

                                No matching products found.

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    <?php } ?>

</div>

<footer>

    <p class="mb-0">
        © 2026 Subi Mobile Accessories Management System
    </p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
