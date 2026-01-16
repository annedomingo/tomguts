<?php 
session_start();
include('server/connect.php');

if (isset($_POST['login_btn'])) {
   
    $email = $_POST['email'];
    $password = $_POST['password']; 

    $stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email=? LIMIT 1");
    $stmt->bind_param('s', $email);

    if ($stmt->execute()) {
     
        $stmt->store_result(); 
        if ($stmt->num_rows === 1) {  
            $stmt->bind_result($user_id, $user_name, $user_email, $user_password);
            $stmt->fetch();

            if (password_verify($password, $user_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $user_name;
                $_SESSION['user_email'] = $user_email;
                $_SESSION['logged_in'] = true;

                header('Location: account.php?message=logged in');
                exit;
            } else {
                header('Location: login.php?error=Invalid credentials');
                exit;
            }
        } else {
            header('Location: login.php?error=Invalid credentials');
            exit;
        }
    } else {
        header('Location: login.php?error=Something went wrong');
        exit;
    }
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



    <!--login-->
    <section class="my-5 py-5">
        <div class="container text-center mt-3 pt-5">
            <h2 class="form-weight-bold">Login</h2>
            <hr class="mx-auto">
        </div>
        <div class="mx-auto">
        <form id="login-form" method="POST" action="login.php">
    <p style="color: red"><?php if(isset($_GET['error'])) { echo $_GET['error']; } ?> </p>
    <div class="form-group">
        <label>Email</label>
        <input type="text" class="form-control" id="login-email" name="email" placeholder="Email" required />
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="password" class="form-control" id="login-password" name="password" placeholder="Password" required />
    </div>

    <div class="form-group">
        <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login" />
    </div>

    <div class="form-group">
        <a id="register-url" href="register.php" class="btn">Don't have an account yet? Register</a>
    </div>
</form>
        </div>
    </section>








      <!--footer mwah-->
      <?php include('footer.php'); ?>
  
  
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
  </html>