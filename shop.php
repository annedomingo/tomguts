<?php 
session_start();
include('server/connect.php');

$products_per_page = 9;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); 

$offset = ($page - 1) * $products_per_page;

$search_query = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search_query)) {
    $total_products_result = $conn->prepare("SELECT COUNT(*) AS total FROM products WHERE product_name LIKE ?");
    $search_term = "%" . $search_query . "%";
    $total_products_result->bind_param("s", $search_term);
} else {
    $total_products_result = $conn->query("SELECT COUNT(*) AS total FROM products");
}

if (!empty($search_query)) {
    $total_products_result->execute();
    $total_products_result = $total_products_result->get_result();
}

$total_products_row = $total_products_result->fetch_assoc();
$total_products = $total_products_row['total'];

$total_pages = ceil($total_products / $products_per_page);

if (!empty($search_query)) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_name LIKE ? LIMIT ? OFFSET ?");
    $stmt->bind_param("sii", $search_term, $products_per_page, $offset);
} else {
    $stmt = $conn->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $products_per_page, $offset);
}

$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<!-- Navigation -->
<?php include('navbar.php'); ?>

<section id="shop" class="container mt-5 py-5">
    <div class="product-section">
        <div class="container">
            <h3>Menu</h3>
            <hr>
            <p>Explore our delish menu</p>
            
            
            <form action="" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" placeholder="Search for products..." 
                           value="<?php echo htmlspecialchars($search_query); ?>">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </form>
        </div>

        <div class="row mx-auto container">
            <?php while($row = $products->fetch_assoc()) { ?>
                <div onclick="window.location.href='single_prod.php?product_id=<?php echo $row['product_id']; ?>';" 
                     class="product text-center col-md-4 col-sm-12"> 
                    <img class="img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>" style="object-fit: cover; aspect-ratio: 1 / 1;"> 
                    <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                    <h4 class="p-price">₱<?php echo $row['product_price']; ?></h4>
                    <a class="btn buy-btn" href="single_prod.php?product_id=<?php echo $row['product_id']; ?>">Buy Now</a> 
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Pagination mweheheheheheh-->
    <nav aria-label="Page navigation">
        <ul class="pagination mt-5">
            <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo htmlspecialchars($search_query); ?>">Previous</a>
            </li>

            <?php for($i = 1; $i <= $total_pages; $i++) { ?>
                <li class="page-item <?php if($i == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search_query); ?>"><?php echo $i; ?></a>
                </li>
            <?php } ?>

            <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo htmlspecialchars($search_query); ?>">Next</a>
            </li>
        </ul>
    </nav>
</section>

<!-- Footer -->
<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
