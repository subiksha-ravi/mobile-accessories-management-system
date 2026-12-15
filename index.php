
<?php
include 'auth.php';
include 'db.php';

// Dashboard Statistics

// Total Products
$total_products_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products"
);
$total_products = mysqli_fetch_assoc($total_products_query)['total'];

// Total Stock Quantity
$total_stock_query = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(quantity), 0) AS total FROM products"
);
$total_stock = mysqli_fetch_assoc($total_stock_query)['total'];

// Low Stock Products
$low_stock_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products
     WHERE quantity BETWEEN 1 AND 5"
);
$low_stock = mysqli_fetch_assoc($low_stock_query)['total'];

// Out of Stock Products
$out_of_stock_query = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products
     WHERE quantity = 0"
);
$out_of_stock = mysqli_fetch_assoc($out_of_stock_query)['total'];

// Get Low Stock Product Details
$low_stock_products = mysqli_query(
    $conn,
    "SELECT id, product_name, category, quantity
     FROM products
     WHERE quantity BETWEEN 1 AND 5
     ORDER BY quantity ASC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Subi Mobile Accessories Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            height: 100%;
            border-top: 4px solid #0d6efd;
        }

        .stat-card h3 {
            font-size: 32px;
            font-weight: bold;
            margin-top: 10px;
        }

        .stat-card p {
            color: #666;
            margin-bottom: 0;
        }

        .stat-icon {
            font-size: 35px;
        }

        .stock-card {
            border-top-color: #198754;
        }

        .low-card {
            border-top-color: #ffc107;
        }

        .out-card {
            border-top-color: #dc3545;
        }

        .alert-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            margin-bottom: 45px;
        }

        .alert-section h2 {
            color: #dc3545;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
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
                    <a class="nav-link" href="customers.php">Customers</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container">

    <!-- HERO SECTION -->
    <section class="hero text-center">
        <h1>Subi Mobile Accessories Management</h1>

        <p>
            Your complete solution for managing mobile accessories,
            products and stock efficiently.
        </p>

        <a href="products.php" class="btn btn-primary mt-3">
            Explore Products
        </a>
    </section>

    <!-- DASHBOARD STATISTICS -->
    <h2 class="page-title text-center">
        Dashboard Statistics
    </h2>

    <div class="row g-4 mb-5">

        <div class="col-md-6 col-lg-3">
            <div class="stat-card">
                <div class="stat-icon">📱</div>
                <h3><?php echo $total_products; ?></h3>
                <p>Total Products</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card stock-card">
                <div class="stat-icon">📦</div>
                <h3><?php echo $total_stock; ?></h3>
                <p>Total Stock Quantity</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card low-card">
                <div class="stat-icon">⚠️</div>
                <h3><?php echo $low_stock; ?></h3>
                <p>Low Stock Products</p>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stat-card out-card">
                <div class="stat-icon">❌</div>
                <h3><?php echo $out_of_stock; ?></h3>
                <p>Out of Stock Products</p>
            </div>
        </div>

    </div>

    <!-- LOW STOCK ALERT -->
    <div class="alert-section">

        <h2 class="text-center">
            ⚠️ Low Stock Alert
        </h2>

        <?php if (mysqli_num_rows($low_stock_products) > 0) { ?>

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">

                    <thead class="table-warning">
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Available Quantity</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($product = mysqli_fetch_assoc($low_stock_products)) { ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($product['product_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        <?php echo $product['quantity']; ?> Left
                                    </span>
                                </td>

                                <td>
                                    <a href="stock.php" class="btn btn-sm btn-primary">
                                        Manage Stock
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>

                    </tbody>

                </table>
            </div>

        <?php } else { ?>

            <div class="alert alert-success text-center mb-0">
                Great! All products have sufficient stock.
            </div>

        <?php } ?>

    </div>

    <!-- MANAGEMENT DASHBOARD -->
    <h2 class="page-title text-center">
        Management Dashboard
    </h2>

    <div class="row g-4 mb-5">

        <!-- Product Management -->
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <div class="card-icon">📱</div>
                <h4>Product Management</h4>
                <p>
                    Add, view, edit and delete mobile accessories
                    easily.
                </p>
                <a href="products.php" class="btn btn-primary">
                    View Products
                </a>
            </div>
        </div>

        <!-- Stock Management -->
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <div class="card-icon">📦</div>
                <h4>Stock Management</h4>
                <p>
                    Monitor available stock and manage product
                    quantities.
                </p>
                <a href="stock.php" class="btn btn-primary">
                    Manage Stock
                </a>
            </div>
        </div>

        <!-- Search Products -->
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <div class="card-icon">🔍</div>
                <h4>Search Products</h4>
                <p>
                    Quickly find accessories by product name
                    or category.
                </p>
                <a href="search.php" class="btn btn-primary">
                    Search Now
                </a>
            </div>
        </div>

        <!-- Customer Management -->
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <div class="card-icon">👥</div>
                <h4>Customer Management</h4>
                <p>
                    Add, view, edit and delete customer details
                    easily.
                </p>
                <a href="customers.php" class="btn btn-primary">
                    Manage Customers
                </a>
            </div>
        </div>

    </div>

</div>

<!-- FOOTER -->
<footer>
    <p class="mb-0">
        © 2026 Subi Mobile Accessories Management System
    </p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
