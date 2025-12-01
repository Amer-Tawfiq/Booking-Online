<?php
session_start();
include 'admin/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        // المستخدم لم يسجل الدخول
        echo "<script>alert('يجب تسجيل الدخول لكتابة تقييم.');</script>";
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $place_name = mysqli_real_escape_string($conn, $_POST['place_name']);
    $review_text = mysqli_real_escape_string($conn, $_POST['review_text']);
    $redirect_page = isset($_POST['redirect_page']) ? $_POST['redirect_page'] : 'islandDetails.html'; // احتياط



    $query = "INSERT INTO reviews (place_name, review_text, user_id, created_at) 
              VALUES ('$place_name', '$review_text', $user_id, NOW())";

    if (mysqli_query($conn, $query)) {
        header("Location: ../$redirect_page?place=" . urlencode($place_name));
        exit();
    } else {
        echo "<script>alert('حدث خطأ أثناء حفظ التقييم.');</script>";
    }
}
?>
