<?php
session_start();
include('server/connect.php');

if (!isset($_SESSION['user_email'])) {
    header('location: login.php');
    exit;
}

$user_email = $_SESSION['user_email'];

$stmt = $conn->prepare("SELECT user_name, user_email FROM users WHERE user_email = ?");
$stmt->bind_param('s', $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "Error fetching user information.";
    exit;
}

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST['changePassword'])) {
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    if ($password !== $confirmPassword) {
        $error_message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters long.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET user_password = ? WHERE user_email = ?");
        $stmt->bind_param('ss', $hashedPassword, $user_email);

        if ($stmt->execute()) {
            $success_message = "Password updated successfully!";
        } else {
            $error_message = "Error updating the password. Please try again.";
        }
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

    <!--Account-->
    <section class="my-5 py-5">
    <div class="row container mx-auto">
        <div class="text-center mt-3 pt-5 col-lg-6 col-md-12 col-sm-12">
            <h3 class="font-weight-bold">Account Info</h3>
            <hr class="mx-auto"> 
            <div class="account-info">
                <p>Name: <span><?php echo htmlspecialchars($user['user_name']); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($user['user_email']); ?></span></p>
                <p><a href="myorders.php" id="orders-btn">Order</a></p>
                <p><a href="?logout=true" class="nav-link">Logout</a></p>
            </div>
        </div>
        <div class="col-lg-6 col-md-12 col-sm-12">
            <form id="account-form" method="POST" action="account.php">
                <h3>Change Password</h3>
                <hr class="mx-auto">

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-group" id="account-password" name="password" placeholder="Password" required/>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" class="form-group" id="account-password-confirm" name="confirmPassword" placeholder="Confirm Password" required/>
                </div>

                <div class="form-group">
                    <input type="submit" name="changePassword" value="Change Password" class="btn" id="change-pass-btn">
                </div>

                <?php
                    if (isset($error_message)) {
                        echo "<div class='alert alert-danger'>$error_message</div>";
                    }

                    if (isset($success_message)) {
                        echo "<div class='alert alert-success'>$success_message</div>";
                    }
                ?>
            </form>
        </div>
    </div>
</section>

<!--footer-->
<?php include('footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
