<?php
include 'db.php';

if(isset($_POST['submit'])){
    $manufacturer = $_POST['manufacturer'];
    $drug = $_POST['drug'];
    $supplied_by = $_POST['supplied_by'];
    $supplies_to = $_POST['supplies_to'];
    $supplied_date = $_POST['supplied_date'];
    $received_date = $_POST['received_date'];

    $sql = "INSERT INTO warehouse
    (manufacturer_name, stored_drugs, supplied_by, supplies_to, supplied_date, received_date)
    VALUES
    ('$manufacturer','$drug','$supplied_by','$supplies_to','$supplied_date','$received_date')";

    if(mysqli_query($conn,$sql)){
        echo "Warehouse Data Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Warehouse Stock</h2>

<form method="POST">
    <input type="text" name="manufacturer" placeholder="Manufacturer Name" required><br><br>

    <input type="text" name="drug" placeholder="Stored Drug" required><br><br>

    <input type="text" name="supplied_by" placeholder="Supplied By" required><br><br>

    <input type="text" name="supplies_to" placeholder="Supplies To Vendor" required><br><br>

    <label>Supplied Date:</label><br>
    <input type="date" name="supplied_date" required><br><br>

    <label>Received Date:</label><br>
    <input type="date" name="received_date" required><br><br>

    <button type="submit" name="submit">Add Warehouse</button>
</form>

</body>
</html>