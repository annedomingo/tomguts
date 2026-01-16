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
$new_status = isset($_POST['order_status']) ? $_POST['order_status'] : null;

if ($order_id === null || $new_status === null) {
    header('Location: view-ord.php?message=Invalid order ID or status.');
    exit;
}

$update_query = "UPDATE orders SET order_status = ? WHERE order_id = ?";
$update_stmt = $conn->prepare($update_query);

if ($update_stmt === false) {
    header('Location: view-order.php?order_id=' . $order_id . '&message=Failed to update order status.');
    exit;
}

$update_stmt->bind_param("si", $new_status, $order_id);

if ($update_stmt->execute()) {
    header('Location: view-order.php?order_id=' . $order_id . '&message=Order status updated successfully.');
} else {
    header('Location: view-order.php?order_id=' . $order_id . '&message=Error updating order status.');
}

$update_stmt->close();
$conn->close();
?>
