<?php 
session_start();

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
if (!isset($_SESSION['total'])) {
  $_SESSION['total'] = 0;
}

if (isset($_POST['add_to_cart'])) {

    $product_id = $_POST['product_id']; 

    if (isset($_SESSION['cart'])) {

        $products_array_ids = array_column($_SESSION['cart'], "product_id");

        if (!in_array($product_id, $products_array_ids)) {

          $product_id = $_POST['product_id'];

            $product_array = array(
                'product_id' => $product_id,
                'product_name' => $_POST['product_name'],
                'product_price' => $_POST['product_price'],
                'product_image' => $_POST['product_image'],
                'product_quantity' => $_POST['product_quantity']
            );

          
            $_SESSION['cart'][$product_id] = $product_array;

        } else {
            echo '<script>alert("Product is already in the cart");</script>';
        }

    } else {
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];
        $product_quantity = $_POST['product_quantity'];

        $product_array = array(
            'product_id' => $product_id,
            'product_name' => $product_name,
            'product_price' => $product_price,
            'product_image' => $product_image,
            'product_quantity' => $product_quantity
        );

        $_SESSION['cart'][$product_id] = $product_array;
    }

    calculateTotalCart();

  }elseif(isset($_POST['remove-product'])){

$product_id = $_POST['product_id'];
unset($_SESSION['cart'][$product_id]);


calculateTotalCart();




  }elseif(isset($_POST['edit_quantity'])){
    $product_id = $_POST['product_id'];
    $product_quantity = $_POST['product_quantity'];
    $product_array = $_SESSION['cart'][$product_id];

    $product_array['product_quantity'] = $product_quantity;

    $_SESSION['cart'][$product_id] = $product_array;


    //total
    calculateTotalCart();

  
} else {
    //header('location:index.php');
}


function calculateTotalCart(){
  $total = 0;
  $total_quantity = 0;
  foreach($_SESSION['cart'] as $key =>$value){

    $product = $_SESSION['cart'][$key];

    $price = $product['product_price'];
    $quantity = $product['product_quantity'];
    
    $total_price = $total_price + ($price * $quantity);
    $total_quantity = $total_quantity + $quantity;
  }

  $_SESSION['total'] = $total_price;
  $_SESSION['quantity'] = $total_quantity;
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




    <!--nav bar raahh-->
    <?php include('navbar.php'); ?>



    <!--cart-->
    <section class="cart container my-5 py-5">
        <div class="container mt-5">
            <h2 class="font-weight-bold">Your Cart</h2>
            <hr>
        </div>

        <table class="mt-5 pt-5">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach($_SESSION['cart'] as $key => $value) {  ?>
            <tr>
                <td>
                    <div class="product-info">
                        <img src="assets/images/<?php echo $value['product_image']; ?>"/>
                        <div>
                            <p><?php echo $value['product_name']; ?> </p>
                            <small><span>P</span><?php echo $value['product_price']; ?></small>
                            <br>
                            <form method="POST" action="cart.php">
                             <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                             <input type="submit" name="remove-product" class="remove-btn" value="remove"/>
                             </form>
                            
                        </div>
                    </div>

                </td>

                <td>
                      
                      <form method="POST" action="cart.php">
                      <input type="hidden" name="product_id" value="<?php echo $value['product_id']; ?>"/>
                      <input type="number" name="product_quantity" value="<?php echo $value['product_quantity']; ?>"/>
                      <input type="submit" class="edit-btn"value="edit" name="edit_quantity"/>  
                      </form> 

                </td>

                <td>
                    <span>P</span>
                    <span class="product-price"><?php echo $value['product_quantity'] * $value['product_price']; ?></span>
                </td>
            </tr>

          <?php }  ?>

            </table>

        </div>
        <div class="cart-total">
          <table>
            <tr>
              <td>Total</td>
              <td><?php echo $_SESSION['total']; ?></td>
            </tr>
            </table>
            </div>


        <div class="checkout-container">
             <form method="POST" action="checkout.php">
            <input type="submit" class="btn checkout-btn" value="Check Out" name="checkout">
          
            </form>
        </div>

    </section>





<!--footer mwah-->
<?php include('footer.php'); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>