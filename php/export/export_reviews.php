<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../pages/login.html");
    exit();
}

include '../admin/db_connect.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=reviews.csv');

$output = fopen('php://output', 'w');
fputcsv($output, ['Review ID', 'User ID', 'Place', 'Review Text', 'Date']);

$query = "SELECT * FROM reviews ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['id'],
        $row['user_id'],
        $row['place_name'],
        $row['review_text'],
        $row['created_at']
    ]);
}

fclose($output);
exit();
?>
