<?php
session_start();
include('server/connect.php');

if(isset($_GET['product_id'])){
  $product_id = $_GET['product_id'];

  $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
  $stmt->bind_param("i",$product_id);

  $stmt->execute();
  
  $product = $stmt->get_result();

  $related_stmt = $conn->prepare("SELECT * FROM products WHERE product_category = (SELECT product_category FROM products WHERE product_id = ?) AND product_id != ? LIMIT 3");
  $related_stmt->bind_param("ii", $product_id, $product_id);
  $related_stmt->execute();
  $related_products = $related_stmt->get_result();

}else{
  header('location: index.php');
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>

    <link rel="stylesheet" href="assets/css/style.css"/>

</head>
<body>

      <!--navigation header--> 
      <?php include('navbar.php'); ?>



<!--single prod-->
      <section class="container single-product my-5 pt-5">

        <div class="row mt-5">
          <?php while($row = $product->fetch_assoc()){ ?>

           
            <div class="col-lg-5 col-md-6 col-sm-12">
                <img class="img-fluid w-100 pb-1" src="assets/images/<?php echo $row['product_image']; ?>" id="mainIMG"/>

                <div class="small-img-group">
                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image']; ?>" width="100%" class="small-img">
                    </div>

                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image2']; ?>" width="100%" class="small-img">
                    </div>

                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image3']; ?>" width="100%" class="small-img">
                    </div>

                    <div class="small-img-col">
                        <img src="assets/images/<?php echo $row['product_image4']; ?>"= width="100%" class="small-img">
                    </div>

                </div>
            </div>

            <div class="col-lg-6 col-md-12 col-sm-12">
                <h6><?php echo $row['product_category']; ?></h6>
                <h3 class="py4"><?php echo $row['product_name']; ?></h3>
                <h2>₱<?php echo $row['product_price']; ?></h2>

                <form method="POST" action="cart.php">
                  <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>" />
                  <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>" />
                  <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>" />
                  <input type="hidden" name="product_price" value="<?php echo $row['product_price']; ?>" />

                  <input type="number" name="product_quantity" value="1"/>
                  <button class="buy-btn" type="submit" name="add_to_cart">Add to Cart</button>
                </form>
                
                <h4 class="mt-5 mb-5">Product Details</h4>
                <span><?php echo $row['product_description']; ?> </span>
            </div>

          <?php } ?>
        </div>
      </section>


       <!--related products ayoko na flez-->
       <section class="product-section">
          <div class="container">
            <h3>Related Meals</h3>
            <hr>
            <p>Check out related meals</p>
          </div>

          <div class="row mx-auto container">
            <?php while($row = $related_products->fetch_assoc()){ ?>
              <div onclick="window.location.href='single_prod.php?product_id=<?php echo $row['product_id']; ?>';" 
                   class="product text-center col-md-4 col-sm-12"> 
                  <img class="img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>" style="object-fit: cover; aspect-ratio: 1 / 1;"> 
                  <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
                  <h4 class="p-price">₱<?php echo $row['product_price']; ?></h4>
                  <a class="btn buy-btn" href="<?php echo "single_prod.php?product_id=".$row['product_id']; ?>">Buy Now</a> 
              </div>
            <?php } ?>
          </div>
       </section>


      <!--footer mwah-->
      <?php include('footer.php'); ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <script>
   var mainIMG = document.getElementById("mainIMG");
   var smallImg = document.getElementsByClassName("small-img");

   for(let i=0; i<4; i++){
    smallImg[i].onclick = function(){
    mainIMG.src = smallImg[i].src;
   }
   }
  </script>
</body>
</html>
