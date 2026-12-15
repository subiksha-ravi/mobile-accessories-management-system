
<?php
include 'auth.php';
include 'db.php';

$message = "";

// Get customer ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: customers.php");
    exit();
}

$id = (int) $_GET['id'];

// Fetch customer details
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM customers WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$customer = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$customer) {
    header("Location: customers.php");
    exit();
}

// Update customer
if (isset($_POST['update_customer'])) {

    $customer_name = trim($_POST['customer_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);

    if ($customer_name == "" || $phone == "") {
        $message = "Customer name and phone number are required.";
    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE customers
             SET customer_name = ?, phone = ?, email = ?, address = ?
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ssssi",
            $customer_name,
            $phone,
            $email,
            $address,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: customers.php?updated=1");
            exit();
        } else {
            $message = "Unable to update customer.";
        }

        mysqli_stmt_close($stmt);
    }

    // Keep entered values if validation fails
    $customer['customer_name'] = $customer_name;
    $customer['phone'] = $phone;
    $customer['email'] = $email;
    $customer['address'] = $address;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container py-4">

    <h2 class="mb-4">Edit Customer</h2>

    <div class="card shadow-sm">

        <div class="card-body">

            <?php if ($message != "") { ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Customer Name *</label>
                    <input type="text"
                           name="customer_name"
                           class="form-control"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($customer['customer_name']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel"
                           name="phone"
                           class="form-control"
                           maxlength="15"
                           value="<?php echo htmlspecialchars($customer['phone']); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           maxlength="100"
                           value="<?php echo htmlspecialchars($customer['email'] ?? ''); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address"
                              class="form-control"
                              rows="3"><?php echo htmlspecialchars($customer['address'] ?? ''); ?></textarea>
                </div>

                <button type="submit"
                        name="update_customer"
                        class="btn btn-primary">
                    Update Customer
                </button>

                <a href="customers.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>

