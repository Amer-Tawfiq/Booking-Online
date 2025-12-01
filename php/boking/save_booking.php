<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.html");
    exit();
}
include '../admin/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // التحقق من تسجيل الدخول
    if (!isset($_SESSION['user_id'])) {
        die("غير مصرح بالوصول!");
    }

    // استقبال البيانات
    $user_id = $_SESSION['user_id']; // أخذ user_id من الجلسة وليس من الفورم
    $destination = $_POST['destination'];
    $trip_date = $_POST['trip_date'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $days = $_POST['days'];
    $accommodation_type = $_POST['accommodation_type'];
    $total_price = $_POST['total_price'];
    $created_at = date('Y-m-d H:i:s'); // الوقت الحالي بتنسيق صحيح

    // // التحقق من القيم
    // echo "User ID: " . $user_id . "<br>";
    // echo "Destination: " . $destination . "<br>";
    // echo "Trip Date: " . $trip_date . "<br>";
    // echo "Adults: " . $adults . "<br>";
    // echo "Children: " . $children . "<br>";
    // echo "Days: " . $days . "<br>";
    // echo "Accommodation Type: " . $accommodation_type . "<br>";
    // echo "Total Price: " . $total_price . "<br>";
    // echo "Created At: " . $created_at . "<br>";

    // تنفيذ أمر الإدخال
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, destination, trip_date, adults, children, days, accommodation_type, total_price, created_at) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("فشل تحضير الجملة: " . $conn->error);
    }

    // ربط القيم بالاستعلام
    $stmt->bind_param("issiiisds", $user_id, $destination, $trip_date, $adults, $children, $days, $accommodation_type, $total_price, $created_at);

    if ($stmt->execute()) { 
        header("Location: ../../dashboard.html"); 
        exit();
    } else {
        echo "خطأ أثناء تنفيذ الحجز:" . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>