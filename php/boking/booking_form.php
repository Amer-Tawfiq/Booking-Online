<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../pages/login.html");
    exit();
}

// استقبل الوجهة من الرابط إذا كانت موجودة
$destination = isset($_GET['destination']) ? htmlspecialchars($_GET['destination']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Your Tour</title>
    
    <style>
        /* عام */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* الحاوية الرئيسية */
.booking-container {
    background-color: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    width: 400px;
    text-align: center;
}

/* العنوان */
h2 {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

/* استايل النموذج */
.booking-form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* الحقول */
.form-group {
    text-align: left;
    margin-bottom: 10px;
}

label {
    font-size: 14px;
    color: #555;
}

input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
    font-size: 14px;
}

input[type="date"], input[type="number"] {
    width: 100%;
}

/* الزر */
.submit-btn {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.submit-btn:hover {
    background-color: #45a049;
}

/* التنسيق الإضافي */
input:disabled {
    background-color: #e9ecef;
    cursor: not-allowed;
}

    </style>
</head>
<body>

<div class="booking-container">
    <h2>Complete Your Booking</h2>

    <form action="save_booking.php" method="POST" class="booking-form">
        <input type="hidden" name="destination" value="<?php echo $destination; ?>">

        <div class="form-group">
            <label for="destination">Destination:</label>
            <input type="text" id="destination" value="<?php echo $destination; ?>" disabled>
        </div>

        <div class="form-group">
            <label for="trip_date">Trip Date:</label>
            <input type="date" name="trip_date" required>
        </div>

        <div class="form-group">
            <label for="adults">Adults:</label>
            <input type="number" name="adults" value="1" min="1" required>
        </div>

        <div class="form-group">
            <label for="children">Children:</label>
            <input type="number" name="children" value="0" min="0" required>
        </div>

        <div class="form-group">
            <label for="days">Days:</label>
            <input type="number" name="days" value="1" min="1" required>
        </div>

        <div class="form-group">
            <label for="accommodation_type">Accommodation Type:</label>
            <select name="accommodation_type" required>
                <option value="Standard">Standard</option>
                <option value="Luxury">Luxury</option>
            </select>
        </div>

        <div class="form-group">
            <label for="total_price">Total Price (SAR):</label>
            <input type="number" name="total_price" step="0.01" required>
        </div>

        <button type="submit" class="submit-btn">Confirm Booking</button>
    </form>
</div>

</body>
</html>
