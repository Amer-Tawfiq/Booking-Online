<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>

<div class="navbar-container">
    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="../../index.html">Home</a></li>
            <li><a href="../notification/add_notification.php">Add Notification</a></li>
        </ul>
        <div class="nav-icons">
            <a href="logout.php"><button class="sign-up">Logout</button></a>
        </div>
    </nav>
</div>

<?php
// إجمالي الإحصائيات
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users"))['total'];
$total_reviews = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews"))['total'];
$total_messages = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM contact_messages"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
?>
<div style="display: flex; justify-content: center; gap: 30px; padding: 30px 0;">
    <div style="background: #f1f1f1; padding: 20px; border-radius: 10px; width: 200px;">
        <h3 style="margin: 0;">Users</h3>
        <p style="font-size: 24px; font-weight: bold;"><?= $total_users ?></p>
    </div>
    <div style="background: #f1f1f1; padding: 20px; border-radius: 10px; width: 200px;">
        <h3 style="margin: 0;">Bookings</h3>
        <p style="font-size: 24px; font-weight: bold;"><?= $total_bookings ?></p>
    </div>
    <div style="background: #f1f1f1; padding: 20px; border-radius: 10px; width: 200px;">
        <h3 style="margin: 0;">Reviews</h3>
        <p style="font-size: 24px; font-weight: bold;"><?= $total_reviews ?></p>
    </div>
    <div style="background: #f1f1f1; padding: 20px; border-radius: 10px; width: 200px;">
        <h3 style="margin: 0;">Messages</h3>
        <p style="font-size: 24px; font-weight: bold;"><?= $total_messages ?></p>
    </div>
</div>

<section class="destination-admin">

<div class="user">
    <h1>Admin Dashboard</h1>

    <!-- Users -->
    <h2>All Users</h2>



    <table border='1' cellpadding='10' style="background: #f1f1f1; padding: 20px; border-radius: 10px; width: 100%;">
    <tr> 
        <th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Registered</th><th>Update</th><th>Delete</th>
    </tr>
    <?php
    $users = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users");
    while ($u = mysqli_fetch_assoc($users)) {
        echo "<tr>";

        // Form التحديث
        echo "<form method='POST' action='../updeta/update_user_role.php'>";
        echo "
            <td>
                {$u['id']}
                <input type='hidden' name='user_id' value='{$u['id']}'>
            </td>
            <td>{$u['name']}</td>
            <td>{$u['email']}</td>
            <td>
                <select name='new_role'>
                    <option value='user' " . ($u['role'] === 'user' ? 'selected' : '') . ">User</option>
                    <option value='admin' " . ($u['role'] === 'admin' ? 'selected' : '') . ">Admin</option>
                </select>
            </td>
            <td>{$u['created_at']}</td>
            <td><button type='submit'>Update</button></td>
        ";
        echo "</form>";

        // Form الحذف
        echo "<form method='POST' action='../delete/delete_user.php' onsubmit=\"return confirm('Are you sure you want to delete this user?');\">";
        echo "
            <input type='hidden' name='user_id' value='{$u['id']}'>
            <td><button type='submit'>Delete</button></td>
        ";
        echo "</form>";

        echo "</tr>";
    }
    ?>
</table>


    <!-- Reviews -->
    <h2>User Reviews</h2>


<table border='1' cellpadding='10' style="display: flex; justify-content: center; gap: 30px; padding: 30px 0;  border-radius: 10px;">
    <tr>
    <!-- <form action="export/export_reviews.php" method="post" style="margin-bottom: 15px;">
    <button type="submit">Export Reviews to CSV</button>
</form></tr> -->
        <th>ID</th><th>User ID</th><th>Place</th><th>Review</th><th>Date</th><th>Action</th>
    </tr>
    <?php
    $reviews = mysqli_query($conn, "SELECT * FROM reviews ORDER BY created_at DESC");
    while ($r = mysqli_fetch_assoc($reviews)) {
        echo "<tr>
                <td>{$r['id']}</td>
                <td>{$r['user_id']}</td>
                <td>{$r['place_name']}</td>
                <td>{$r['review_text']}</td>
                <td>{$r['created_at']}</td>
                <td>
                    <form method='POST' action='../reviews/delete_review.php'>
                        <input type='hidden' name='review_id' value='{$r['id']}'>
                        <button type='submit' onclick=\"return confirm('Delete review?')\">Delete</button>
                    </form>
                </td>
              </tr>";
    }
    ?>
</table>

    <!-- Bookings -->
    <h2>All Bookings</h2>
    <!-- <form action="export_bookings.php" method="post" style="margin-bottom: 15px;">
    <button type="submit">Export Bookings to CSV</button>
</form> -->

    <?php
    $bookings = mysqli_query($conn, "SELECT * FROM bookings ORDER BY created_at DESC");
    if (mysqli_num_rows($bookings) > 0) {
        echo "<table border='1' cellpadding='8'><tr>
            <th>User ID</th><th>Destination</th><th>Date</th><th>Adults</th>
            <th>Children</th><th>Days</th><th>Type</th><th>Total</th><th>Created</th><th>Action</th>
        </tr>";
        while ($b = mysqli_fetch_assoc($bookings)) {
            echo "<tr>
                    <td>{$b['user_id']}</td>
                    <td>{$b['destination']}</td>
                    <td>{$b['trip_date']}</td>
                    <td>{$b['adults']}</td>
                    <td>{$b['children']}</td>
                    <td>{$b['days']}</td>
                    <td>{$b['accommodation_type']}</td>
                    <td>{$b['total_price']}</td>
                    <td>{$b['created_at']}</td>
                    <td>
                        <form method='POST' action='../boking/delete_booking.php'>
                            <input type='hidden' name='booking_id' value='{$b['id']}'>
                            <button type='submit' onclick=\"return confirm('Delete booking?')\">Delete</button>
                        </form>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else echo "No bookings found.";
    ?>

    <!-- Contact Messages -->
    <h2>Contact Messages</h2>
<table border='1' cellpadding='10'>
    <tr><th>Name</th><th>Email</th><th>Message</th><th>Date</th><th>Action</th></tr>
    <?php
    $messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY created_at DESC");
    while ($m = mysqli_fetch_assoc($messages)) {
        echo "<tr>
                <td>{$m['name']}</td>
                <td>{$m['email']}</td>
                <td>{$m['message']}</td>
                <td>{$m['created_at']}</td>
                <td>
                    <form method='POST' action='../delete/delete_message.php'>
                        <input type='hidden' name='msg_id' value='{$m['id']}'>
                        <button type='submit' onclick=\"return confirm('Delete message?')\">Delete</button>
                    </form>
                </td>
              </tr>";
    }
    ?>
</table>
</section>
</body>
</html>
