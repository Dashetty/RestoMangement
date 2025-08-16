<?php
$conn = new mysqli("localhost", "root", "", "restohotel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$customer_id = $_POST['customer_id'];
$name = $_POST['name'];
$table_number = $_POST['table_number'];

$sql = "INSERT INTO reservations (customer_id, name, table_number) VALUES ('$customer_id', '$name', '$table_number')";
echo $conn->query($sql) ? "Reservation made successfully" : "Error: " . $conn->error;

$conn->close();
?>
