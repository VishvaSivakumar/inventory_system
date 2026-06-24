<?php
include 'db.php';

if(isset($_POST['submit'])){
    $warehouse = $_POST['warehouse'];
    $order_id = $_POST['order_id'];
    $customer = $_POST['customer'];
    $address = $_POST['address'];
    $drug = $_POST['drug'];

    $sql = "INSERT INTO delivery
    (warehouse_name, order_id, customer_name, delivery_address, drugs)
    VALUES
    ('$warehouse','$order_id','$customer','$address','$drug')";

    if(mysqli_query($conn,$sql)){
        echo "Delivery Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Delivery Tracking</h2>

<form method="POST">

<input type="text" name="warehouse" placeholder="Warehouse Name" required><br><br>

<input type="text" name="order_id" placeholder="Order ID" required><br><br>

<input type="text" name="customer" placeholder="Customer Name" required><br><br>

<input type="text" name="address" placeholder="Delivery Address" required><br><br>

<input type="text" name="drug" placeholder="Drug Name" required><br><br>

<button type="submit" name="submit">Add Delivery</button>

</form>

</body>
</html>