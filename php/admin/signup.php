<?php
header("Access-Control-Allow-Origin: *"); // السماح لجميع النطاقات
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // السماح بالطلبات من النوع POST وGET
header("Access-Control-Allow-Headers: Content-Type"); // السماح بالرؤوس المطلوبة

session_start();
include 'db_connect.php'; // هنا عدلت أيضاً المسار إذا كان db_connect.php خارج admin

// تفعيل عرض الأخطاء
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    if ($password !== $confirm_password) {
        $_SESSION['signup_error'] = "كلمة المرور غير متطابقة!";
        header("Location: ../../signup.html");
        exit();
    }

    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $_SESSION['signup_error'] = "البريد الإلكتروني مسجل مسبقاً!";
        header("Location: ../../signup.html");
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $insert_stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($insert_stmt->execute()) {
        $_SESSION['signup_success'] = "تم التسجيل بنجاح! يمكنك تسجيل الدخول الآن.";
        header("Location: ../../login.html");
        exit();
    } else {
        $_SESSION['signup_error'] = "خطأ في التسجيل: " . $conn->error;
        header("Location: ../../signup.html");
        exit();
    }

    $stmt->close();
    $insert_stmt->close();
    $conn->close();
}
?>
