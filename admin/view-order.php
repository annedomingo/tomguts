<?php
session_start();

include('../server/connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($conn === false) {
    die("ERROR: Could not connect to the database: " . mysqli_connect_error());
}

$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
if ($order_id === null) {
    header('Location: myorders.php?message=Invalid order ID');
    exit;
}

$query = "SELECT 
                oi.order_id, 
                p.product_name, 
                p.product_image, 
                p.product_price, 
                oi.product_quantity, 
                o.order_date, 
                o.order_status, 
                o.user_phone, 
                o.user_address, 
                u.user_email, 
                o.order_cost 
            FROM 
                order_items oi
            JOIN 
                products p ON oi.product_id = p.product_id
            JOIN 
                orders o ON oi.order_id = o.order_id
            JOIN 
                users u ON o.user_id = u.user_id
            WHERE 
                oi.order_id = ?";

$stmt = $conn->prepare($query);

if ($stmt === false) {
    die('ERROR: Failed to prepare the query: ' . mysqli_error($conn));
}

$stmt->bind_param("i", $order_id);

if (!$stmt->execute()) {
    die('ERROR: Failed to execute the query: ' . mysqli_error($conn));
}

$stmt->store_result();
$stmt->bind_result($order_id, $product_name, $product_image, $product_price, $product_quantity, $order_date, $order_status, $user_phone, $user_address, $user_email, $order_cost);

$order_data = $stmt->fetch(); 

if (!$order_data) {
    echo "<p>No details found for this order.</p>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css"/>

    <style>
    .long-division-line {
        border: 1px solid #000;
        width: 100%;
        margin: 20px 0;
    }

    .breadcrumb {
  font-size: 5px;
  opacity: 0.7;
    }

    .breadcrumb a {
    color: #000;
    text-decoration: none;
    }

    .breadcrumb a:hover {
    text-decoration: underline;
    }
        </style>
</head>
<body>

<?php include('login-head.php'); ?>
<?php include('side.php'); ?>

<h9 class="breadcrumb">
    <a href="order.php">Orders  </a> >> View Order
    </h9>

<section>
    <div class="container text-center">
        <h2 class="form-weight-bold">Order Details</h2>
        <hr class="mx-auto">
    </div>
    <div class="row">
        <div class="col-lg-8">
            <table class="table table-bordered table-responsive">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    do {
                        $total_price = $product_price * $product_quantity;
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($product_name) . "</td>";
                        echo "<td><a href='../assets/images/" . htmlspecialchars($product_image) . "' target='_blank'><img src='../assets/images/" . htmlspecialchars($product_image) . "' alt='" . htmlspecialchars($product_name) . "' width='100'></a></td>";
                        echo "<td>P " . number_format($product_price, 2) . "</td>";
                        echo "<td>" . htmlspecialchars($product_quantity) . "</td>";
                        echo "<td>P " . number_format($total_price, 2) . "</td>";
                        echo "</tr>";
                    } while ($stmt->fetch()); 
                    ?>
                </tbody>
            </table>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5>Order Summary</h5> 
                </div>
                <div class="card-body">
                    <p>Order ID: <?php echo $order_id; ?></p> 
                    <p>Order Date: <?php echo date('F j, Y', strtotime($order_date)); ?></p>
                    <p>User Email: <?php echo htmlspecialchars($user_email); ?></p> 
                    <p>Phone Number: <?php echo htmlspecialchars($user_phone); ?></p> 
                    <p>Delivery Address: <?php echo htmlspecialchars($user_address); ?></p> 
                    <p>Total:<strong> P <?php echo number_format($order_cost, 2); ?></strong></p> 
                    <br>
                    <p class="text-center"><strong>___________________________</strong></p>

                    <p><strong>Order Status: <?php echo htmlspecialchars($order_status); ?></strong></p>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5>Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="ud-status.php?order_id=<?php echo $order_id; ?>">
                        <div class="mb-3">
                            <label for="order_status" class="form-label">Order Status</label>
                            <select name="order_status" id="order_status" class="form-control" required>
                                <option value="pending" <?php echo ($order_status == 'pending' ? 'selected' : ''); ?>>Pending</option>
                                <option value="shipped" <?php echo ($order_status == 'shipped' ? 'selected' : ''); ?>>Shipped</option>
                                <option value="delivered" <?php echo ($order_status == 'delivered' ? 'selected' : ''); ?>>Delivered</option>
                                <option value="cancelled" <?php echo ($order_status == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Update Status</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAd1p4" crossorigin="anonymous"></script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>