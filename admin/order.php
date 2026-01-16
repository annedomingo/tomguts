<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<?php include('login-head.php'); ?>
<?php include('side.php'); ?>

<div class="admin-dashboard-content">
    <div class="">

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

    $query = "SELECT o.order_id, o.user_id, o.order_cost, o.order_status, o.user_address, o.order_date 
              FROM orders o
              ORDER BY o.order_date DESC";

    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        die('ERROR: Failed to prepare the query: ' . mysqli_error($conn));
    }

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

    $stmt->bind_result($order_id, $user_id, $order_cost, $order_status, $user_address, $order_date);
    ?>

    <section>
        <div class="container text-center">
            <h2 class="form-weight-bold">All Orders</h2>
            <hr class="mx-auto">
        </div>
        <div class="mx-auto">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User ID</th>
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
                        echo "<td>" . htmlspecialchars($user_id) . "</td>";
                        echo "<td>P " . number_format($order_cost, 2) . "</td>";
                        echo "<td>" . ucfirst($order_status) . "</td>";
                        echo "<td>" . date('F j, Y', strtotime($order_date)) . "</td>";
                        echo "<td><a href='view-order.php?order_id=" . $order_id . "' class='btn btn-primary'>View Order</a></td>";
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

    </div>
</div>
</body>
</html>
