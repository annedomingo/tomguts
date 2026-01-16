<?php
session_start();
include('server/connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($conn === false) {
    die("ERROR: Could not connect to the database: " . mysqli_connect_error());
}

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "Invalid order ID.";
    exit;
}

$order_id = $_GET['order_id'];

$query_items = "SELECT oi.product_name, oi.product_image, oi.product_price, oi.product_quantity, oi.order_date
                FROM order_items oi
                WHERE oi.order_id = ?";

$query_summary = "SELECT u.user_name, o.user_phone, o.user_address, o.order_date, o.order_cost, o.order_status
                  FROM orders o
                  JOIN users u ON o.user_id = u.user_id
                  WHERE o.order_id = ?";

$stmt_items = $conn->prepare($query_items);
$stmt_items->bind_param('i', $order_id);
$stmt_items->execute();
$stmt_items->store_result();
$stmt_items->bind_result($product_name, $product_image, $product_price, $product_quantity, $order_date);

$stmt_summary = $conn->prepare($query_summary);
$stmt_summary->bind_param('i', $order_id);
$stmt_summary->execute();
$stmt_summary->store_result();
$stmt_summary->bind_result($user_name, $user_phone, $user_address, $order_date_summary, $order_cost, $order_status);

if ($stmt_items->num_rows == 0 || $stmt_summary->num_rows == 0) {
    echo "No details found for this order.";
    exit;
}

$stmt_summary->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
    .img-square {
        width: 100px;
        height: 100px;
        object-fit: cover; 
        margin: 0 auto; 
    }
</style>
</head>
<body>

    <!-- Navigation -->
    <?php include('navbar.php'); ?>

    <!-- Order Details -->
    <section class="container mt-10 my-5 p-5">
        <h2 class="text-center mb-4">Order Details</h2>

        <!-- Product List -->
        <div class="mb-4">
            <h3>Products in Order</h3>
            <div class="row">
                <?php while ($stmt_items->fetch()) { ?>
                    <div class="col-md-4 mb-3">
                    <div class="card">
                        <img src="assets/images/<?php echo htmlspecialchars($product_image); ?>" class="card-img-top img-square" alt="Product Image">
                        <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product_name); ?></h5>
                        <p class="card-text">P <?php echo number_format($product_price, 2); ?> x <?php echo $product_quantity; ?></p>
                        <p class="card-text"><small class="text-muted">Ordered on: <?php echo date('F j, Y', strtotime($order_date)); ?></small></p>
                        </div>
                    </div>
                </div>

                <?php } ?>
            </div>
        </div>

        <h3>Order Summary</h3>
        <div class="list-group">
            <div class="list-group-item">
                <strong>Name:</strong> <?php echo htmlspecialchars($user_name); ?>
            </div>
            <div class="list-group-item">
                <strong>Phone Number:</strong> <?php echo htmlspecialchars($user_phone); ?>
            </div>
            <div class="list-group-item">
                <strong>Delivery Address:</strong> <?php echo htmlspecialchars($user_address); ?>
            </div>
            <div class="list-group-item">
                <strong>Order Date:</strong> <?php echo date('F j, Y', strtotime($order_date_summary)); ?>
            </div>
            <div class="list-group-item">
                <strong>Order Status:</strong> <?php echo ucfirst(htmlspecialchars($order_status)); ?>
            </div>
            <div class="list-group-item">
                <strong>Total Cost:</strong> P <?php echo number_format($order_cost, 2); ?>
            </div>
            
        </div>

        <!-- Return to Orders Button -->
        <div class="mt-4 text-center">
            <a href="myorders.php" class="btn btn-primary">Return to My Orders</a>
        </div>
    </section>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>

<?php

$stmt_items->close();
$stmt_summary->close();
$conn->close();
?>
