
<?php
include 'auth.php';
include 'db.php';

$message = "";

// Add customer
if (isset($_POST['add_customer'])) {

    $customer_name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($customer_name == "" || $phone == "") {

        $message = "Customer name and phone number are required.";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO customers (customer_name, phone, email, address)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $customer_name,
            $phone,
            $email,
            $address
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: customers.php?added=1");
            exit();
        } else {
            $message = "Unable to add customer.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Delete customer
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {

    $id = (int) $_GET['delete'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM customers WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: customers.php?deleted=1");
        exit();
    } else {
        $message = "Unable to delete customer.";
    }

    mysqli_stmt_close($stmt);
}

// Success messages
if (isset($_GET['added'])) {
    $message = "Customer added successfully!";
}

if (isset($_GET['updated'])) {
    $message = "Customer updated successfully!";
}

if (isset($_GET['deleted'])) {
    $message = "Customer deleted successfully!";
}

// Fetch customers
$result = mysqli_query(
    $conn,
    "SELECT * FROM customers ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Management</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container py-4">

    <!-- Page Heading -->
    <h2 class="mb-4">Customer Management</h2>

    <a href="index.php" class="btn btn-secondary mb-3">
        Back to Dashboard
    </a>

    <!-- Message -->
    <?php if ($message != "") { ?>

        <div class="alert alert-info">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>


    <!-- Add Customer Form -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">Add New Customer</h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Customer Name *
                        </label>

                        <input type="text"
                               name="customer_name"
                               class="form-control"
                               maxlength="100"
                               required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Phone Number *
                        </label>

                        <input type="tel"
                               name="phone"
                               class="form-control"
                               maxlength="15"
                               required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               maxlength="100">

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Address
                        </label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="2"></textarea>

                    </div>

                </div>


                <button type="submit"
                        name="add_customer"
                        class="btn btn-primary">

                    Add Customer

                </button>

            </form>

        </div>

    </div>


    <!-- Customer List -->
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">Customer List</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">

                        <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>

                    </thead>


                    <tbody>

                    <?php if (mysqli_num_rows($result) > 0) { ?>

                        <?php while ($customer = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $customer['id']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer['customer_name']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer['phone']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer['email'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer['address'] ?? ''); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($customer['created_at']); ?>
                                </td>

                                <td>

                                    <!-- Edit Button -->
                                    <a href="edit_customer.php?id=<?php echo $customer['id']; ?>"
                                       class="btn btn-warning btn-sm">

                                        Edit

                                    </a>


                                    <!-- Delete Button -->
                                    <a href="customers.php?delete=<?php echo $customer['id']; ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Are you sure you want to delete this customer?');">

                                        Delete

                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>

                            <td colspan="7" class="text-center">

                                No customers found.

                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
