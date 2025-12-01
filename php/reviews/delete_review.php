<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/login.html");
    exit();
}
include '../admin/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $review_id = $_POST['review_id'];

    $stmt = $conn->prepare("DELETE FROM reviews WHERE id = ?");
    $stmt->bind_param("i", $review_id);
    if ($stmt->execute()) {
        header("Location: ../admine/admin_dashboard.php");
    } else {
        echo "Error deleting review: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
