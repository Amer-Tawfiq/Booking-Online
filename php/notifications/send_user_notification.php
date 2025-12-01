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
    <title>Send User Notification</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="navbar-container">
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="../admin/admin_dashboard.php">Admin Dashboard</a></li>
                <li><a href="send_user_notification.php" class="active">Notify User</a></li>
                <li><a href="../admin/logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <section class="booking-section" style="max-width: 600px; margin: 0 auto;">
        <h2>Send Notification to User</h2>
        <form action="process_user_notification.php" method="POST">
            <label for="user_id">User ID:</label>
            <input type="number" name="user_id" required>
            <textarea name="message" rows="5" placeholder="Enter message..." required></textarea>
            <button type="submit" class="btn-book" style="width:100%;">Send</button>
        </form>
    </section>
</body>
</html>
