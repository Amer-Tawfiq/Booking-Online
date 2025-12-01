<?php
session_start();
include '../admin/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $id = intval($_POST['user_id']);
    $query = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        // حذف ناجح
        header("Location: ../admin/admin_dashboard.php");
        exit();
    } else {
        echo "Error deleting user: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
