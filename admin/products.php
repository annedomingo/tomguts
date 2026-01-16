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

        $query = "SELECT product_id, product_name, product_category, product_description, product_price 
                     FROM products
                     ORDER BY product_name ASC";

        $stmt = $conn->prepare($query);

        if ($stmt === false) {
            die('ERROR: Failed to prepare the query: ' . mysqli_error($conn));
        }

        if (!$stmt->execute()) {
            die('ERROR: Failed to execute the query: ' . mysqli_error($conn));
        }

        $stmt->store_result();

        if ($stmt->num_rows === 0) {
            echo "<p>No products found</p>";
        }

        $stmt->bind_result($product_id, $product_name, $product_category, $product_description, $product_price);
        ?>

        <section>
            <div class="container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="form-weight-bold">All Products</h2>
                    <div class="ms-auto">
                        <a href="add-cat.php" class="btn btn-success me-2">Add Category</a>
                        <a href="add-prod.php" class="btn btn-success">Add Product</a>
                    </div>
                </div>
                <hr class="mx-auto">
            </div>
            <div class="mx-auto">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($stmt->fetch()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($product_id) . "</td>";
                            echo "<td>" . htmlspecialchars($product_name) . "</td>";
                            echo "<td>" . htmlspecialchars($product_category) . "</td>";
                            echo "<td><div style='max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;'> 
                                    " . htmlspecialchars($product_description) . "</div></td>"; // Fixed width and ellipsis for description
                            echo "<td>P " . number_format($product_price, 2) . "</td>";
                            echo "<td>
                                    <a href='edit-prod.php?product_id=" . $product_id . "' class='btn btn-primary'>Edit</a>
                                    <a href='del-prod.php?product_id=" . $product_id . "' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this product?\");'>Delete</a>
                                </td>";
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

    </div>
</div>
</body>
</html>