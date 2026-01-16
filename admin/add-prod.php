<?php
session_start();

include('../server/connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name']);
    $product_category = $_POST['product_category'];
    $product_description = trim($_POST['product_description']);
    $product_price = floatval($_POST['product_price']);

    $image_errors = [];
    $image_names = [];
    $image_fields = ['product_image', 'product_image2', 'product_image3', 'product_image4'];

    $default_image = ''; 

    foreach ($image_fields as $image_field) {
        if (isset($_FILES[$image_field]) && $_FILES[$image_field]['error'] === UPLOAD_ERR_OK) {
            $target_dir = "../assets/images/"; // Adjust this to your desired directory
            $target_file = $target_dir . basename($_FILES[$image_field]['name']);

            if (move_uploaded_file($_FILES[$image_field]['tmp_name'], $target_file)) {
                $image_names[$image_field] = basename($_FILES[$image_field]['name']);
            } else {
                $image_errors[] = "Error uploading " . $image_field . ".";
            }
        } 
    }

    // If only one image is uploaded, use it for all fields
    if (isset($image_names['product_image']) && 
        !isset($image_names['product_image2']) && 
        !isset($image_names['product_image3']) && 
        !isset($image_names['product_image4'])) {
        $default_image = $image_names['product_image'];
        $image_names['product_image2'] = $default_image;
        $image_names['product_image3'] = $default_image;
        $image_names['product_image4'] = $default_image;
    }

    if (empty($image_errors)) {
        $query = "INSERT INTO products (product_name, product_category, product_description, product_price, 
                                         product_image, product_image2, product_image3, product_image4) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($query);

        if ($stmt === false) {
            die('ERROR: Failed to prepare the query: ' . mysqli_error($conn));
        }

        $stmt->bind_param('sssdssss', $product_name, $product_category, $product_description, $product_price, 
                                 $image_names['product_image'], $image_names['product_image2'], 
                                 $image_names['product_image3'], $image_names['product_image4']);

        if ($stmt->execute()) {
            $success_message = "Product added successfully!";
        } else {
            $error_message = "Failed to add the product. Please try again.";
        }

        $stmt->close();
    } else {
        $error_message = implode('<br>', $image_errors);
    }
}

$category_query = "SELECT category_id, category_name FROM category";
$category_result = $conn->query($category_query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">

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


<?php include('login-head.php'); ?>
<?php include('side.php'); ?>
<body>

<section class="">

    <div class="container" style="width: 300%">
        <h2 class="text-center">Add New Product</h2>
        <hr style="width: 50%; margin: 0 auto;">

        <?php if (isset($success_message)) echo "<div class='alert alert-success'>$success_message</div>"; ?>
        <?php if (isset($error_message)) echo "<div class='alert alert-danger'>$error_message</div>"; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="product_name" class="form-label">Product Name</label>
                <input type="text" class="form-control" id="product_name" name="product_name" required>
            </div>

            <div class="mb-3">
                <label for="product_category" class="form-label">Category</label>
                <select class="form-select" id="product_category" name="product_category" required>
                    <option value="">Select Category</option>
                    <?php while ($row = $category_result->fetch_assoc()) { ?>
                        <option value="<?php echo $row['category_name']; ?>"><?php echo $row['category_name']; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="product_description" class="form-label">Product Description</label>
                <textarea class="form-control" id="product_description" name="product_description" rows="4" required></textarea>
            </div>

            <div class="mb-3">
                <label for="product_price" class="form-label">Product Price (PHP)</label>
                <input type="number" step="0.01" class="form-control" id="product_price" name="product_price" required>
            </div>

            <div class="mb-3">
                <label for="product_image" class="form-label">Product Image</label>
                <input type="file" class="form-control" id="product_image" name="product_image" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="product_image2" class="form-label">Product Image 2</label>
                <input type="file" class="form-control" id="product_image2" name="product_image2" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="product_image3" class="form-label">Product Image 3</label>
                <input type="file" class="form-control" id="product_image3" name="product_image3" accept="image/*">
            </div>

            <div class="mb-3">
                <label for="product_image4" class="form-label">Product Image 4</label>
                <input type="file" class="form-control" id="product_image4" name="product_image4" accept="image/*">
            </div>

            <button type="submit" class="btn btn-primary">Add Product</button>
        </form>
    </div>
</section>

<?php $conn->close(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>