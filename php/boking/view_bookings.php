<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.html");
    exit();
}
include '../admin/db_connect.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'user'; // لو مافي role اعتبره عادي

// حدد الاستعلام حسب الدور
if ($role === 'admin') {
    $sql = "SELECT * FROM bookings ORDER BY created_at DESC";
} else {
    $sql = "SELECT * FROM bookings WHERE user_id = $user_id ORDER BY created_at DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bookings</title>
    <link rel="stylesheet" href="../../style/styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            color: #777;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<!-- استدعاء النافبار -->
<div id="navbar-placeholder"></div>
<script src="../../navbar.js"></script>

<h2>Bookings</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr>
            <th>ID</th>";
    if ($role === 'admin') {
        echo "<th>User ID</th>";
    }
    echo   "<th>Destination</th>
            <th>Trip Date</th>
            <th>Adults</th>
            <th>Children</th>
            <th>Days</th>
            <th>Accommodation</th>
            <th>Total Price</th>
            <th>Booking Date</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>";
        if ($role === 'admin') {
            echo "<td>{$row['user_id']}</td>";
        }
        echo    "<td>{$row['destination']}</td>
                <td>{$row['trip_date']}</td>
                <td>{$row['adults']}</td>
                <td>{$row['children']}</td>
                <td>{$row['days']}</td>
                <td>{$row['accommodation_type']}</td>
                <td>{$row['total_price']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<div class='no-data'>No bookings found.</div>";
}

mysqli_close($conn);
?>

</body>
</html>
