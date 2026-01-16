<?php
session_start();
include('../server/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    if ($id > 0) {
        $promoteQuery = "INSERT INTO admins (admin_id, admin_name, admin_email) 
                         SELECT user_id, user_name, user_email FROM users WHERE user_id = $id";
        $deleteUserQuery = "DELETE FROM users WHERE user_id = $id";

        if ($conn->query($promoteQuery) && $conn->query($deleteUserQuery)) {
            $_SESSION['success'] = "User promoted successfully!";
        } else {
            $_SESSION['error'] = "Failed to promote user: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Invalid user ID.";
    }
}

header('Location: accounts.php');
exit();
