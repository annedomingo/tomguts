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

$user_id = $_SESSION['user_id'];

$query = "SELECT o.order_id, o.order_cost, o.order_status, o.order_date 
          FROM orders o
          WHERE o.user_id = ? 
          ORDER BY o.order_date DESC";

$stmt = $conn->prepare($query);

if ($stmt === false) {
    die('ERROR: Failed to prepare the query: ' . mysqli_error($conn));
}

$stmt->bind_param('i', $user_id);

if (!$stmt->execute()) {
    die('ERROR: Failed to execute the query: ' . mysqli_error($conn));
}

$stmt->store_result();

if ($stmt->num_rows === 0) {
    if (!isset($_GET['message'])) {
        header('Location: myorders.php?message=No orders found');
        exit;
    }
}

$stmt->bind_result($order_id, $order_cost, $order_status, $order_date);
?>

<section class="m-5 p-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">My Orders</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total Price</th>
                    <th>Order Status</th>
                    <th>Order Date</th>
                    <th>Action</th> 
                </tr>
            </thead>
            <tbody>
                <?php
                while ($stmt->fetch()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($order_id) . "</td>";
                    echo "<td> ₱ " . number_format($order_cost, 2) . "</td>";
                    echo "<td>" . ucfirst($order_status) . "</td>";
                    echo "<td>" . date('F j, Y', strtotime($order_date)) . "</td>";
                    echo "<td><a href='view-order.php?order_id=" . urlencode($order_id) . "' class='btn btn-primary'>View</a></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</section>

<?php
$stmt->close();
$conn->close();
?>

<?php
if (isset($_GET['message'])) {
    echo "<script>alert('" . htmlspecialchars($_GET['message']) . "');</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <!-- Navigation header -->
    <?php include('navbar.php'); ?>

    <!-- Footer -->
    <?php include('footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
