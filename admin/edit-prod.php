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

if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    die('ERROR: Product ID not provided.');
}

$product_id = intval($_GET['product_id']);

$query = "SELECT product_name, product_category, product_description, product_price, product_image, product_image2, product_image3, product_image4 
          FROM products 
          WHERE product_id = ?";
$stmt = $conn->prepare($query);

if ($stmt === false) {
    die('ERROR: Could not prepare query: ' . mysqli_error($conn));
}

$stmt->bind_param('i', $product_id);

if (!$stmt->execute()) {
    die('ERROR: Could not execute query: ' . mysqli_error($conn));
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('ERROR: Product not found.');
}

$product = $result->fetch_assoc();

$stmt->close();

$category_query = "SELECT category_name FROM category";
$category_result = $conn->query($category_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_name = htmlspecialchars($_POST['product_name']);
    $new_category = htmlspecialchars($_POST['product_category']); 
    $new_description = htmlspecialchars($_POST['product_description']);
    $new_price = floatval($_POST['product_price']);

    $new_image = '';
    $new_image2 = '';
    $new_image3 = '';
    $new_image4 = '';

    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] === 0) {
        $target_dir = "../assets/images/"; // Adjust this to your desired directory
        $target_file = $target_dir . basename($_FILES["product_image"]["name"]);
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $new_image = basename($_FILES["product_image"]["name"]);
        } else {
            echo "Error uploading image 1.";
        }
    }

    if (isset($_FILES['product_image2']) && $_FILES['product_image2']['error'] === 0) {
        $target_file = $target_dir . basename($_FILES["product_image2"]["name"]);
        if (move_uploaded_file($_FILES["product_image2"]["tmp_name"], $target_file)) {
            $new_image2 = basename($_FILES["product_image2"]["name"]);
        } else {
            echo "Error uploading image 2.";
        }
    }

    if (isset($_FILES['product_image3']) && $_FILES['product_image3']['error'] === 0) {
        $target_file = $target_dir . basename($_FILES["product_image3"]["name"]);
        if (move_uploaded_file($_FILES["product_image3"]["tmp_name"], $target_file)) {
            $new_image3 = basename($_FILES["product_image3"]["name"]);
        } else {
            echo "Error uploading image 3.";
        }
    }

    if (isset($_FILES['product_image4']) && $_FILES['product_image4']['error'] === 0) {
        $target_file = $target_dir . basename($_FILES["product_image4"]["name"]);
        if (move_uploaded_file($_FILES["product_image4"]["tmp_name"], $target_file)) {
            $new_image4 = basename($_FILES["product_image4"]["name"]);
        } else {
            echo "Error uploading image 4.";
        }
    }

    // Update in the dbzz
    $update_query = "UPDATE products 
                     SET 
                         product_name = ?, 
                         product_category = ?, 
                         product_description = ?, 
                         product_price = ?, 
                         product_image = ?, 
                         product_image2 = ?, 
                         product_image3 = ?, 
                         product_image4 = ? 
                     WHERE 
                         product_id = ?";
    $update_stmt = $conn->prepare($update_query);

    if ($update_stmt === false) {
        die('ERROR: Could not prepare update query: ' . mysqli_error($conn));
    }

    $update_stmt->bind_param('sssdsssss', $new_name, $new_category, $new_description, $new_price, $new_image, $new_image2, $new_image3, $new_image4, $product_id);

    if ($update_stmt->execute()) {
        header('Location: products.php?message=Product updated successfully');
        exit;
    } else {
        echo 'ERROR: Could not update the product: ' . mysqli_error($conn);
    }

    $update_stmt->close();
}

$conn->close();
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

<body>

    <div class="container">
        <h9 class="breadcrumb">
            <a href="products.php"> Products </a> >> Edit Product
        </h9>

        <h2>Edit Product</h2>
        <form method="POST" action="" enctype="multipart/form-data"> 
            <div class="mb-3">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" id="product_name" name="product_name" class="form-control" value="<?php echo htmlspecialchars($product['product_name']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="product_category" class="form-label">Category</label>
                <select class="form-select" id="product_category" name="product_category" required>
                    <option value="">Select Category</option>
                    <?php while ($category_row = $category_result->fetch_assoc()) { ?>
                        <option value="<?php echo htmlspecialchars($category_row['category_name']); ?>" 
                            <?php if ($product['product_category'] == $category_row['category_name']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($category_row['category_name']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="product_description" class="form-label">Description</label>
                <textarea id="product_description" name="product_description" class="form-control" rows="4" required><?php echo htmlspecialchars($product['product_description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="product_price" class="form-label">Price</label>
                <input type="number" step="0.01" id="product_price" name="product_price" class="form-control" value="<?php echo htmlspecialchars($product['product_price']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="product_image" class="form-label">Image 1</label>
                <input type="file" id="product_image" name="product_image" class="form-control">
            </div>
            <div class="mb-3">
                <label for="product_image2" class="form-label">Image 2</label>
                <input type="file" id="product_image2" name="product_image2" class="form-control">
            </div>
            <div class="mb-3">
                <label for="product_image3" class="form-label">Image 3</label>
                <input type="file" id="product_image3" name="product_image3" class="form-control">
            </div>
            <div class="mb-3">
                <label for="product_image4" class="form-label">Image 4</label>
                <input type="file" id="product_image4" name="product_image4" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>