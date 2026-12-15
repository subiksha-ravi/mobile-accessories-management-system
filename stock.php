
<?php
include 'auth.php';
include 'db.php';

$message = "";

// EXPORT STOCK HISTORY TO CSV
if (isset($_GET['export'])) {

    $export_query = mysqli_query(
        $conn,
        "SELECT stock.id,
                products.product_name,
                stock.quantity_added,
                stock.quantity_removed,
                stock.updated_at
         FROM stock
         INNER JOIN products
         ON stock.product_id = products.id
         ORDER BY stock.id DESC"
    );

    if (!$export_query) {
        die("Unable to export stock history.");
    }

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="stock_history.csv"');

    $output = fopen('php://output', 'w');

    fputcsv($output, [
        'ID',
        'Product Name',
        'Quantity Added',
        'Quantity Removed',
        'Operation',
        'Updated At'
    ]);

    while ($row = mysqli_fetch_assoc($export_query)) {

        $operation = ($row['quantity_added'] > 0)
            ? 'Stock Added'
            : 'Stock Removed';

        fputcsv($output, [
            $row['id'],
            $row['product_name'],
            $row['quantity_added'],
            $row['quantity_removed'],
            $operation,
            $row['updated_at']
        ]);
    }

    fclose($output);
    exit();
}


// UPDATE STOCK
if (isset($_POST['update_stock'])) {

    $product_id = (int) $_POST['product_id'];
    $stock_type = $_POST['stock_type'];
    $stock_quantity = $_POST['stock_quantity'];

    if (
        $product_id <= 0 ||
        !in_array($stock_type, ['add', 'remove']) ||
        !preg_match('/^[1-9]\d*$/', $stock_quantity)
    ) {
        $message = "invalid";
    } else {

        $stock_quantity = (int) $stock_quantity;

        mysqli_begin_transaction($conn);

        try {

            if ($stock_type === "add") {

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE products
                     SET quantity = quantity + ?
                     WHERE id = ?"
                );

                mysqli_stmt_bind_param(
                    $stmt, "ii", $stock_quantity, $product_id
                );

            } else {

                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE products
                     SET quantity = quantity - ?
                     WHERE id = ? AND quantity >= ?"
                );

                mysqli_stmt_bind_param(
                    $stmt, "iii",
                    $stock_quantity, $product_id, $stock_quantity
                );
            }

            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) !== 1) {
                throw new Exception("stock_error");
            }

            mysqli_stmt_close($stmt);

            $quantity_added = ($stock_type === "add")
                ? $stock_quantity : 0;

            $quantity_removed = ($stock_type === "remove")
                ? $stock_quantity : 0;

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO stock
                 (product_id, quantity_added, quantity_removed, updated_at)
                 VALUES (?, ?, ?, NOW())"
            );

            mysqli_stmt_bind_param(
                $stmt, "iii",
                $product_id, $quantity_added, $quantity_removed
            );

            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            mysqli_commit($conn);

            header("Location: stock.php?success=1");
            exit();

        } catch (Throwable $e) {

            mysqli_rollback($conn);

            if ($e->getMessage() === "stock_error") {
                $message = "stock_error";
            } else {
                $message = "error";
            }
        }
    }
}


// FETCH PRODUCTS
$products = mysqli_query(
    $conn,
    "SELECT id, product_name, quantity
     FROM products
     ORDER BY product_name ASC"
);


// STOCK REPORT STATISTICS
$report_query = mysqli_query(
    $conn,
    "SELECT
        COALESCE(SUM(quantity_added), 0) AS total_added,
        COALESCE(SUM(quantity_removed), 0) AS total_removed,
        COUNT(*) AS total_transactions
     FROM stock"
);

$report = mysqli_fetch_assoc($report_query);


// FETCH STOCK HISTORY
$history = mysqli_query(
    $conn,
    "SELECT stock.id,
            products.product_name,
            stock.quantity_added,
            stock.quantity_removed,
            stock.updated_at
     FROM stock
     INNER JOIN products
     ON stock.product_id = products.id
     ORDER BY stock.id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stock Management - Subi Mobile Accessories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>

        .report-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
            height: 100%;
            border-top: 4px solid #0d6efd;
        }

        .report-card h3 {
            font-size: 30px;
            font-weight: bold;
            margin-top: 10px;
        }

        .report-card p {
            color: #666;
            margin-bottom: 0;
        }

        .report-icon {
            font-size: 32px;
        }

        .added-card {
            border-top-color: #198754;
        }

        .removed-card {
            border-top-color: #dc3545;
        }

        .transaction-card {
            border-top-color: #ffc107;
        }

        /* PRINT SETTINGS */

        @media print {

            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                color: black !important;
            }

            .container {
                width: 100% !important;
                max-width: 100% !important;
            }

            .report-card {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
                padding: 15px !important;
            }

            .table {
                width: 100% !important;
                font-size: 11px !important;
            }

            .table th,
            .table td {
                border: 1px solid #999 !important;
            }

            h2, h4 {
                color: black !important;
            }

            footer {
                display: none !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            @page {
                size: landscape;
                margin: 12mm;
            }
        }

    </style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg no-print">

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

    <h2 class="page-title">Stock Management</h2>

    <p class="text-secondary mb-4">
        Manage available stock and track stock updates.
    </p>


    <?php if (isset($_GET['success'])) { ?>

        <div class="alert alert-success no-print">
            Stock updated successfully!
        </div>

    <?php } ?>


    <?php if ($message === "invalid") { ?>

        <div class="alert alert-warning no-print">
            Please enter valid stock details.
        </div>

    <?php } elseif ($message === "stock_error") { ?>

        <div class="alert alert-danger no-print">
            Product not found or insufficient available stock.
        </div>

    <?php } elseif ($message === "error") { ?>

        <div class="alert alert-danger no-print">
            Unable to update stock. Please try again.
        </div>

    <?php } ?>


    <!-- STOCK REPORT -->

    <h4 class="mb-3">Stock History Report</h4>

    <div class="row g-4 mb-5">

        <div class="col-md-4">

            <div class="report-card added-card">

                <div class="report-icon">📥</div>

                <h3>
                    <?php echo $report['total_added']; ?>
                </h3>

                <p>Total Stock Added</p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="report-card removed-card">

                <div class="report-icon">📤</div>

                <h3>
                    <?php echo $report['total_removed']; ?>
                </h3>

                <p>Total Stock Removed</p>

            </div>

        </div>


        <div class="col-md-4">

            <div class="report-card transaction-card">

                <div class="report-icon">📊</div>

                <h3>
                    <?php echo $report['total_transactions']; ?>
                </h3>

                <p>Total Transactions</p>

            </div>

        </div>

    </div>


    <!-- UPDATE STOCK FORM -->

    <div class="form-container mx-auto mb-5 no-print"
         style="max-width:750px;">

        <h4 class="mb-4">Update Stock</h4>

        <form method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Select Product
                </label>

                <select name="product_id"
                        class="form-select"
                        required>

                    <option value="">
                        Choose Product
                    </option>

                    <?php while ($product = mysqli_fetch_assoc($products)) { ?>

                        <option value="<?php echo $product['id']; ?>">

                            <?php
                            echo htmlspecialchars($product['product_name'])
                                . " (Available: "
                                . $product['quantity']
                                . ")";
                            ?>

                        </option>

                    <?php } ?>

                </select>

            </div>


            <div class="mb-3">

                <label class="form-label">
                    Stock Operation
                </label>

                <select name="stock_type"
                        class="form-select"
                        required>

                    <option value="">
                        Select Operation
                    </option>

                    <option value="add">
                        Add Stock
                    </option>

                    <option value="remove">
                        Remove Stock
                    </option>

                </select>

            </div>


            <div class="mb-4">

                <label class="form-label">
                    Quantity
                </label>

                <input type="number"
                       name="stock_quantity"
                       class="form-control"
                       min="1"
                       step="1"
                       placeholder="Enter quantity"
                       required>

            </div>


            <button type="submit"
                    name="update_stock"
                    class="btn btn-primary">

                Update Stock

            </button>

        </form>

    </div>


    <!-- STOCK HISTORY TABLE -->

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">

        <h4 class="mb-0">Detailed Stock History</h4>

        <div class="d-flex gap-2 flex-wrap no-print">

            <a href="stock.php?export=1"
               class="btn btn-success">

                📥 Export Stock Report

            </a>

            <button type="button"
                    onclick="window.print()"
                    class="btn btn-primary">

                🖨️ Print Report

            </button>

        </div>

    </div>


    <div class="table-container">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-primary">

                    <tr>
                        <th>ID</th>
                        <th>Product Name</th>
                        <th>Quantity Added</th>
                        <th>Quantity Removed</th>
                        <th>Operation</th>
                        <th>Updated At</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($history && mysqli_num_rows($history) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($history)) { ?>

                        <tr>

                            <td>
                                <?php echo $row['id']; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['product_name']); ?>
                            </td>

                            <td class="text-success fw-bold">
                                <?php echo $row['quantity_added']; ?>
                            </td>

                            <td class="text-danger fw-bold">
                                <?php echo $row['quantity_removed']; ?>
                            </td>

                            <td>

                                <?php if ($row['quantity_added'] > 0) { ?>

                                    <span class="badge bg-success">
                                        Stock Added
                                    </span>

                                <?php } else { ?>

                                    <span class="badge bg-danger">
                                        Stock Removed
                                    </span>

                                <?php } ?>

                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['updated_at']); ?>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>

                        <td colspan="6"
                            class="text-center text-secondary py-4">

                            No stock updates available.

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<footer class="no-print">

    <p class="mb-0">
        © 2026 Subi Mobile Accessories Management System
    </p>

</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
