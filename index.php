<?php 
session_start();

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



      <!--homepage-->
      <section id="home">
        <div class="container">
          <h5>Fresh and Healthy,</h5>
          <h1><span>JUST A CLICK AWAY!</span></h1>
          <p>TomGuts with Fresh, Healthy Meals at Your Doorstep!</p>
          <a href="shop.php"><button>Shop Now</button></a>
        </div>
      </section>


     
      <div class="container text-center mt-5 py-5">
        <h3>Eat Fresh, Live Well </h3>
        <p>Healthy Meals Delivered to Your Doorstep!</p>
      </div>
          
          

        </div>
      </section>

      <!--foods-->
      <section id="new" class="w-100">
        <div class="row p-0 m-0">
          <!--food1-->
          <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
            <img class="img-fluid" src="assets/images/salad.png"/>
            <div class="details">
              <h2>Salads</h2>
              <a href="shop.php"><button class="text-uppercase">Shop Now</button></a>
            </div>
          </div>

          <!--food2-->
          <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
            <img class="img-fluid" src="assets/images/protein.png"/>
            <div class="details">
              <h2>Protein Packed Bowls</h2>
              <a href="shop.php"><button class="text-uppercase">Shop Now</button></a>
            </div>
          </div>
      

      <!--food3-->
      <div class="one col-lg-4 col-md-12 col-sm-12 p-0">
        <img class="img-fluid" src="assets/images/wrap.png"/>
        <div class="details">
          <h2>Low Calorie Wraps</h2>
          <a href="shop.php"><button class="text-uppercase">Shop Now</button></a>
        </div>
      </div>
    </div>
    </section>



    <!--featured foods-->
    <section id="featured"class="my-5 pb-5">
      <div class="container text-center mt-5 py-5">
        <h3>Featured Meals</h3>
        <hr class="mx-auto">
        <p>Satisfy Your Cravings with Our Healthy Choices- Check out now!</p>
      </div>

      <div class="row mx-auto container-fluid">

      <?php include('server/get_featured_products.php');?>
      <?php while($row= $featured_products->fetch_assoc()) {     ?>
        <div class="product text-center col-md-4 col-sm-12">
          <img class="img-fluid mb-3" src="assets/images/<?php echo $row['product_image']; ?>"/>
          
          <h5 class="p-name"><?php echo $row['product_name']; ?></h5>
          <h4 class="p-price"><?php echo $row['product_price']; ?></h4>
          <a href="single_prod.php?product_id=<?php echo $row['product_id'];?>"><button class="buy-btn">Buy Now</button></a>
        </div>

       
        <?php } ?>
      </div>
    </section>

<!--footer mwah-->
<?php include('footer.php'); ?>
    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>