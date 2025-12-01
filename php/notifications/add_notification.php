<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Notification</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="navbar-container">
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="admin_dashboard.php">Admin Dashboard</a></li>
                <li><a href="add_notification.php" class="active">Add Notification</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <section class="booking-section" style="max-width: 600px; margin: 0 auto;">
        <h2>Send New Notification</h2>
        <form action="process_notification.php" method="POST">
            <textarea name="message" rows="5" placeholder="Enter notification message..." required></textarea>
            <button type="submit" class="btn-book" style="width:100%;">Send Notification</button>
        </form>
    </section>
</body>
</html>
