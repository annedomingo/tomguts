<?php
session_start();
include('../server/connect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);

    if ($id > 0) {
        $checkAdminQuery = "SELECT admin_id, admin_name, admin_email FROM admins WHERE admin_id = $id";
        $adminResult = $conn->query($checkAdminQuery);

        if ($adminResult && $adminResult->num_rows > 0) {
            $admin = $adminResult->fetch_assoc();

            $insertUserQuery = $conn->prepare("INSERT INTO users (user_id, user_name, user_email) VALUES (?, ?, ?)");
            $insertUserQuery->bind_param("iss", $admin['admin_id'], $admin['admin_name'], $admin['admin_email']);

            $conn->begin_transaction();
            try {
                $insertUserQuery->execute();
                $deleteAdminQuery = "DELETE FROM admins WHERE admin_id = $id";
                $conn->query($deleteAdminQuery);
                $conn->commit();
                $_SESSION['success'] = "Admin demoted successfully!";
            } catch (Exception $e) {
                $conn->rollback();
                $_SESSION['error'] = "Failed to demote admin: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = "Admin not found.";
        }
    } else {
        $_SESSION['error'] = "Invalid admin ID.";
    }
}
header('Location: accounts.php');
exit();

