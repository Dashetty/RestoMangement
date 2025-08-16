<?php
$conn = new mysqli("localhost", "root", "", "restohotel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$name = $_POST['name'];
$role = $_POST['role'];
$contact = $_POST['contact_details'];
$salary = $_POST['salary'];
$table_assignment = $_POST['table_assignment'];

$sql = "INSERT INTO staff (name, role, contact_details, salary, table_assignment)
        VALUES ('$name', '$role', '$contact', '$salary', '$table_assignment')";

echo $conn->query($sql) ? "Staff assigned successfully" : "Error: " . $conn->error;

$conn->close();
?>
