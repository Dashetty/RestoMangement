<?php
include 'db.php';

$table_number = $_POST['table_number'];
$order_id = $_POST['order_id'];
$quantity = $_POST['quantity'];

$sql = "INSERT INTO table_assignment (table_number, order_id, quantity)
        VALUES ('$table_number', '$order_id', '$quantity')";

if ($conn->query($sql) === TRUE) {
    echo "Table assigned.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>