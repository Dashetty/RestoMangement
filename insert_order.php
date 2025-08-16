

<?php
include 'db.php';

$customer_id = $_POST['customer_id'];
$order_date = $_POST['order_date'];
$status = $_POST['status'];
$total_price = $_POST['total_price'];

$sql = "INSERT INTO orders (customer_id, order_date, status, total_price)
        VALUES ('$customer_id', '$order_date', '$status', '$total_price')";

if ($conn->query($sql) === TRUE) {
    echo "Order placed.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>