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

$total_cost_query = "SELECT SUM(order_cost) AS total_cost 
                     FROM orders 
                     WHERE order_status = 'delivered'";
$total_cost_result = $conn->query($total_cost_query);
$total_cost_row = $total_cost_result->fetch_assoc();
$total_cost = $total_cost_row['total_cost'] ?? 0; 

$total_orders_query = "SELECT COUNT(*) AS total_orders FROM orders";
$total_orders_result = $conn->query($total_orders_query);
$total_orders_row = $total_orders_result->fetch_assoc();
$total_orders = $total_orders_row['total_orders'];

$on_hold_orders_query = "SELECT COUNT(*) AS on_hold_orders 
                         FROM orders 
                         WHERE order_status = 'on_hold'";
$on_hold_orders_result = $conn->query($on_hold_orders_query);
$on_hold_orders_row = $on_hold_orders_result->fetch_assoc();
$on_hold_orders = $on_hold_orders_row['on_hold_orders'];

$pending_orders_query = "SELECT COUNT(*) AS pending_orders 
                         FROM orders 
                         WHERE order_status = 'pending'";
$pending_orders_result = $conn->query($pending_orders_query);
$pending_orders_row = $pending_orders_result->fetch_assoc();
$pending_orders = $pending_orders_row['pending_orders'];

$shipped_orders_query = "SELECT COUNT(*) AS shipped_orders 
                         FROM orders 
                         WHERE order_status = 'shipped'";
$shipped_orders_result = $conn->query($shipped_orders_query);
$shipped_orders_row = $shipped_orders_result->fetch_assoc();
$shipped_orders = $shipped_orders_row['shipped_orders'];


$delivered_orders_query = "SELECT COUNT(*) AS delivered_orders 
                         FROM orders 
                         WHERE order_status = 'delivered'";
$delivered_orders_result = $conn->query($delivered_orders_query);
$delivered_orders_row = $delivered_orders_result->fetch_assoc();
$delivered_orders = $delivered_orders_row['delivered_orders'];

/*cancel ka sakin nyeh*/
$cancelled_orders_query = "SELECT COUNT(*) AS cancelled_orders 
                         FROM orders 
                         WHERE order_status = 'cancelled'";
$cancelled_orders_result = $conn->query($cancelled_orders_query);
$cancelled_orders_row = $cancelled_orders_result->fetch_assoc();
$cancelled_orders = $cancelled_orders_row['cancelled_orders'];

$total_users_query = "SELECT COUNT(*) AS total_users FROM users";
$total_users_result = $conn->query($total_users_query);
$total_users_row = $total_users_result->fetch_assoc();
$total_users = $total_users_row['total_users'];

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

    <?php include('login-head.php'); ?>
    <?php include('side.php'); ?>
<body>
    <section>
            <div class="container">
            <div class="row">
            <div class="col-md-3 mb-4">
            <div class="card text-white bg-primary">
            <div class="card-header">SALES</div>
            <div class="card-body">
            <h5 class="card-title">P <?php echo number_format($total_cost, 2); ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-success">
            <div class="card-header">Total Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $total_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
            <div class="card-header">On Hold Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $on_hold_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-warning">
            <div class="card-header">Pending Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $pending_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-info">
            <div class="card-header">Shipped Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $shipped_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-secondary">
            <div class="card-header">Delivered Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $delivered_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-danger"> 
            <div class="card-header">Cancelled Orders:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $cancelled_orders; ?></h5>
            </div>
            </div>
            </div>

            <div class="col-md-3 mb-4">
            <div class="card text-white bg-secondary">
            <div class="card-header">Total User Accounts:</div>
            <div class="card-body">
            <h5 class="card-title"><?php echo $total_users; ?></h5>
            </div>
            </div>
            </div>
            </div>
            </div>
            </section>

</body>
</html>