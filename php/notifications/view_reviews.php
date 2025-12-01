<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.html");
    exit();
}
include '../admin/db_connect.php';

$sql = "SELECT * FROM reviews ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

echo "<h2>All Reviews</h2>";

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Place</th>
            <th>Review</th>
            <th>Date</th>
          </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['user_id']}</td>
                <td>{$row['place_name']}</td>
                <td>{$row['review_text']}</td>
                <td>{$row['created_at']}</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "No reviews found.";
}

mysqli_close($conn);
?>
