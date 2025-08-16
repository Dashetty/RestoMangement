<?php
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "restohotel";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create billing table if it doesn't exist
$createTableSQL = "CREATE TABLE IF NOT EXISTS billing (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    tax DECIMAL(10, 2) NOT NULL,
    discount DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!$conn->query($createTableSQL)) {
    die("Table creation failed: " . $conn->error);
}

// Get form data
$order_id = $_POST['order_id'];
$total_amount = $_POST['total_amount'];
$tax = $_POST['tax'];
$discount = $_POST['discount'];
$payment_method = $_POST['payment_method'];
$payment_status = $_POST['payment_status'];

// Insert billing data
$stmt = $conn->prepare("INSERT INTO billing (order_id, total_amount, tax, discount, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("idddds", $order_id, $total_amount, $tax, $discount, $payment_method, $payment_status);

if ($stmt->execute()) {
    echo "<h3>Bill Generated Successfully!</h3>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
