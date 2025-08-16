<?php
$conn = new mysqli("localhost", "root", "", "restohotel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$name = $_POST['name'];
$id = $_POST['id'];

$sql = "INSERT INTO customers (id, name) VALUES ('$id', '$name')";
echo $conn->query($sql) ? "Customer added successfully" : "Error: " . $conn->error;

$conn->close();
?>
