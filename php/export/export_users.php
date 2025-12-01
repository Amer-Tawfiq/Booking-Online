<?php
include '../admin/db_connect.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=users.csv');

$output = fopen('php://output', 'w');

// العناوين
fputcsv($output, ['ID', 'Name', 'Email', 'Role', 'Created At']);

// البيانات
$result = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users");
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, $row);
}
fclose($output);
exit();
?>
