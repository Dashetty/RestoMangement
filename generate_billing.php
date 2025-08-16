<!-- <?php
$conn = new mysqli("localhost", "root", "", "restohotel");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$order_id = $_POST['order_id'];
$total_amount = $_POST['total_amount'];
$tax = $_POST['tax'];
$discount = $_POST['discount'];
$payment_method = $_POST['payment_method'];
$payment_status = $_POST['payment_status'];

$sql = "INSERT INTO billing (order_id, total_amount, tax, discount, payment_method, payment_status)
        VALUES ('$order_id', '$total_amount', '$tax', '$discount', '$payment_method', '$payment_status')";

echo $conn->query($sql) ? "Bill generated successfully" : "Error: " . $conn->error;

$conn->close();
?> -->
