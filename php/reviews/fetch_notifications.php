<?php
include '../admin/db_connect.php';

$query = "SELECT message, created_at FROM notifications ORDER BY created_at DESC LIMIT 5";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='notification-item'>";
    echo "<p><strong>{$row['message']}</strong><br><small>{$row['created_at']}</small></p>";
    echo "</div><hr>";
}
?>
