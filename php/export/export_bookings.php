<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/login.html");
    exit();
}

include '../admin/db_connect.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=bookings.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Booking ID', 'User ID', 'Destination', 'Trip Date', 'Adults', 'Children', 'Days', 'Accommodation', 'Total Price', 'Booking Date']);

$query = "SELECT * FROM bookings ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['user_id'],
        $row['destination'],
        $row['trip_date'],
        $row['adults'],
        $row['children'],
        $row['days'],
        $row['accommodation_type'],
        $row['total_price'],
        $row['created_at']
    ]);
}

fclose($output);
exit();
?>
