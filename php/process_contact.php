<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}
include 'admin/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../contact.html?success=1");  // فقط إعادة توجيه مع success=1
        exit();
    } else {
        header("Location: ../contact.html?success=0");  // إعادة توجيه مع success=0 في حالة الخطأ
        exit();
    }

    mysqli_close($conn);
} else {
    header("Location: ../contact.html");
    exit();
}
?>
