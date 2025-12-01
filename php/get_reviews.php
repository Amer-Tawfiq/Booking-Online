<?php
session_start();
include 'admin/db_connect.php';

if (isset($_GET['place'])) {
    $place_name = mysqli_real_escape_string($conn, $_GET['place']);

    $query = "SELECT reviews.review_text, reviews.created_at, users.name 
              FROM reviews 
              JOIN users ON reviews.user_id = users.id 
              WHERE place_name = '$place_name' 
              ORDER BY reviews.created_at DESC";

    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<div class='review-box'>";
        echo "<strong>" . htmlspecialchars($row['name']) . "</strong><br>";
        echo "<p>" . htmlspecialchars($row['review_text']) . "</p>";
        echo "<small>" . $row['created_at'] . "</small>";
        echo "</div><hr>";
    }
} else {
    echo "No place specified.";
}
?>
