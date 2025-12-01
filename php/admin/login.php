<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); // السماح لجميع النطاقات
header("Access-Control-Allow-Methods: POST, GET, OPTIONS"); // السماح بالطلبات من النوع POST وGET
header("Access-Control-Allow-Headers: Content-Type"); // السماح بالرؤوس المطلوبة

session_start();
include 'db_connect.php'; // التأكد من أن المسار صحيح لملف db_connect.php

// التحقق من أن الطلب هو POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // استعلام آمن ضد الـ SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role']; // 'user' أو 'admin'

            $token = bin2hex(random_bytes(16)); 
            
            // العودة برد JSON عند النجاح
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'role' => $user['role'] ,// إرسال الدور للمستخدم (مهم لتوجيهه لاحقًا)
                'token' => $token
            ]);
        } else {
            // العودة برد JSON عند فشل كلمة المرور
            echo json_encode([
                'success' => false,
                'message' => 'Incorrect password!'
            ]);
        }
    } else {
        // العودة برد JSON عند عدم وجود البريد الإلكتروني
        echo json_encode([
            'success' => false,
            'message' => 'Email not registered!'
        ]);
    }
    exit(); // تأكد من أن السكربت يتوقف هنا بعد إرسال الاستجابة
}
?>
