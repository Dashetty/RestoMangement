<?php
$conn = new mysqli("localhost", "root", "", "restohotel");
$result = $conn->query("SELECT Order_id, Status FROM `order`");

$orders = [];
while($row = $result->fetch_assoc()) {
  $orders[] = $row;
}

echo json_encode($orders);
?>
