<?php
session_start();
include('../server/connect.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

    <?php include('login-head.php'); ?>
    <?php include('side.php'); ?>
<body>
    <script>
        function confirmAction(action, id) {
            let message = "";

            if (action === "promote") {
                message = "Are you sure you want to promote this user to admin?";
            } else if (action === "demote") {
                message = "Are you sure you want to demote this admin to user?";
            } else if (action === "removeUser") {
                message = "Are you sure you want to remove this user?";
            } else if (action === "removeUser") {
                message = "Are you sure you want to remove this admin?";
            }

            if (window.confirm(message)) {
                document.getElementById("actionForm").action = action + ".php";
                document.getElementById("itemId").value = id;
                document.getElementById("actionForm").submit();
            }
        }
    </script>
</head>

<body>
    <div class="container mt-4">
        <h2>Account Management</h2>
        <h3>Users</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $userQuery = "SELECT * FROM users ORDER BY user_id ASC";
                $userResult = $conn->query($userQuery);

                while ($user = $userResult->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>{$user['user_id']}</td>";
                    echo "<td>{$user['user_name']}</td>";
                    echo "<td>{$user['user_email']}</td>";
                    echo "<td>";
                    echo "<button onclick=\"confirmAction('promote', {$user['user_id']})\" class='btn btn-primary btn-sm'>Promote</button> ";
                    //echo "<button onclick=\"confirmAction('removeUser', {$user['user_id']})\" class='btn btn-danger btn-sm'>Remove</button>";
                    //i decided to remove this nalang po.
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>

        <h3>Admins</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Admin ID</th>
            <th>Admin Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $adminQuery = "SELECT * FROM admins ORDER BY admin_id ASC";
        $adminResult = $conn->query($adminQuery);

        while ($admin = $adminResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$admin['admin_id']}</td>";
            echo "<td>{$admin['admin_name']}</td>";
            echo "<td>{$admin['admin_email']}</td>";
            echo "<td>";
            echo "<button onclick=\"confirmAction('demote', {$admin['admin_id']})\" class='btn btn-secondary btn-sm'>Demote</button>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

    </div>

    <form id="actionForm" method="post" style="display: none;">
        <input type="hidden" name="id" id="itemId">
    </form>

    <script src="../script/bootstrap.bundle.min.js"></script>
</body>

</html>
