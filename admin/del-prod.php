<?php
session_start();
include('../server/connect.php');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check if the product_id is provided
if (isset($_GET['product_id']) && !empty($_GET['product_id'])) {
    $product_id = intval($_GET['product_id']); // Get the product_id from the URL

    // Prepare the DELETE query
    $query = "DELETE FROM products WHERE product_id = ?";
    $stmt = $conn->prepare($query);

    if ($stmt === false) {
        die('ERROR: Could not prepare the query: ' . mysqli_error($conn));
    }

    // Bind the product_id parameter
    $stmt->bind_param('i', $product_id);

    // Execute the query
    if ($stmt->execute()) {
        header('Location: products.php?message=Product deleted successfully');
        exit;
    } else {
        echo 'ERROR: Could not delete the product: ' . mysqli_error($conn);
    }

    $stmt->close();
} else {
    echo 'ERROR: Product ID not provided.';
}

$conn->close();
?>
