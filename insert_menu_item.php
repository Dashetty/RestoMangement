<?php
include 'db.php';

$name = $_POST['name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];

$sql = "INSERT INTO menu_item (name, description, price, category)
        VALUES ('$name', '$desc', '$price', '$category')";

if ($conn->query($sql) === TRUE) {
    echo "Menu item added.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>