<?php
include 'db.php';

if(isset($_POST['submit'])){
    $warehouse_name = $_POST['warehouse_name'];
    $drug_name = $_POST['drug_name'];
    $quantity = $_POST['quantity'];
    $arrival_date = $_POST['arrival_date'];
    $expiry_date = $_POST['expiry_date'];

    if($quantity < 10){
        $status = "Low Stock";
    }
    else{
        $status = "Stock Available";
    }

    $sql = "INSERT INTO warehouse_stock
    (warehouse_name, drug_name, stock_quantity, arrival_date, expiry_date, status)
    VALUES
    ('$warehouse_name','$drug_name','$quantity','$arrival_date','$expiry_date','$status')";

    if(mysqli_query($conn,$sql)){
        echo "Stock Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Warehouse Stock Management</h2>

<form method="POST">

    <input type="text" name="warehouse_name" placeholder="Warehouse Name" required><br><br>

    <input type="text" name="drug_name" placeholder="Drug Name" required><br><br>

    <input type="number" name="quantity" placeholder="Stock Quantity" required><br><br>

    <label>Arrival Date:</label><br>
    <input type="date" name="arrival_date" required><br><br>

    <label>Expiry Date:</label><br>
    <input type="date" name="expiry_date" required><br><br>

    <button type="submit" name="submit">Add Stock</button>

</form>
</body>
</html>