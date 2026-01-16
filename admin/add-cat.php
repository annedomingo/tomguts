<?php
session_start();
include('../server/connect.php');

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_category'])) {
        $category_id = intval($_POST['category_id']);
        $category_name = trim($_POST['category_name']);

        if (!empty($category_name)) {
            $query = "UPDATE category SET category_name = ? WHERE category_id = ?";
            $stmt = $conn->prepare($query);
            if ($stmt) {
                $stmt->bind_param('si', $category_name, $category_id);
                $stmt->execute();
                $stmt->close();
            }
        }
    } elseif (isset($_POST['add_category'])) {
        $category_name = trim($_POST['category_name']);

        if (!empty($category_name)) {
            $query = "INSERT INTO category (category_name) VALUES (?)";
            $stmt = $conn->prepare($query);
            if ($stmt) {
                $stmt->bind_param('s', $category_name);
                $stmt->execute();
                $stmt->close();
            }
        }
    } elseif (isset($_POST['delete_category'])) {
        $category_id = intval($_POST['category_id']);

        if ($category_id > 0) {
            $query = "DELETE FROM category WHERE category_id = ?";
            $stmt = $conn->prepare($query);
            if ($stmt) {
                $stmt->bind_param('i', $category_id);
                $stmt->execute();
                $stmt->close();
            }
        }
    }
}

$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;
$edit_category_name = '';
if ($category_id > 0) {
    $query = "SELECT category_name FROM category WHERE category_id = ?";
    $stmt = $conn->prepare($query);
    if ($stmt) {
        $stmt->bind_param('i', $category_id);
        $stmt->execute();
        $stmt->bind_result($edit_category_name);
        $stmt->fetch();
        $stmt->close();
    }
}

$query = "SELECT category_id, category_name FROM category ORDER BY category_name ASC";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($category_id, $category_name);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>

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
<body>
<?php include('login-head.php'); ?>
<?php include('side.php'); ?>

<div class="admin-dashboard-content">
    <div class="container">

    <h9 class="breadcrumb">
    <a href="products.php">Products</a> > Add Category
    </h9>


    <h3>Add New Category</h3>
    <div class="mb-2">
        <form method="POST" action="">
            <div class="mb-3">
                <label for="new_category_name" class="form-label">Category Name</label>
                <input type="text" class="form-control" id="new_category_name" name="category_name">
            </div>
            <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
        </form>
</div>
        <hr class="long-division-line">

        <h3>Existing Categories</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($stmt->fetch()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($category_name) . "</td>";
                    echo "<td>
                            <a href='edit-cat.php?category_id=" . $category_id . "' class='btn btn-primary'>Edit</a>
                            <form method='POST' action='' style='display:inline;'>
                                <input type='hidden' name='category_id' value='" . $category_id . "'>
                                <button type='submit' name='delete_category' class='btn btn-danger'>Delete</button>
                            </form>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
