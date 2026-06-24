<?php
include 'db.php';

if(isset($_POST['submit'])){
    $warehouse = $_POST['warehouse'];
    $customer = $_POST['customer'];
    $address = $_POST['address'];
    $drug = $_POST['drug'];
    $order_date = $_POST['order_date'];

    $sql = "INSERT INTO orders_table
    (warehouse_name, customer_name, delivery_address, drug_name, order_date)
    VALUES
    ('$warehouse','$customer','$address','$drug','$order_date')";

    if(mysqli_query($conn,$sql)){
        echo "Order Placed Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Place Order</h2>

<form method="POST">

<input type="text" name="warehouse" placeholder="Warehouse Name" required><br><br>

<input type="text" name="customer" placeholder="Customer Name" required><br><br>

<input type="text" name="address" placeholder="Delivery Address" required><br><br>

<input type="text" name="drug" placeholder="Drug Name" required><br><br>

<label>Order Date:</label><br>
<input type="date" name="order_date" required><br><br>

<button type="submit" name="submit">Place Order</button>

</form>
</body>
</html>