<?php
include 'db.php';

if(isset($_POST['submit'])){
    $vendor_name = $_POST['vendor_name'];
    $drug = $_POST['drug'];
    $warehouse = $_POST['warehouse'];
    $location = $_POST['location'];
    $supplied_date = $_POST['supplied_date'];
    $received_date = $_POST['received_date'];

    $sql = "INSERT INTO vendors
    (vendor_name, supplied_drugs, warehouse_source, location, supplied_date, received_date)
    VALUES
    ('$vendor_name','$drug','$warehouse','$location','$supplied_date','$received_date')";

    if(mysqli_query($conn,$sql)){
        echo "Vendor Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Vendor</h2>

<form method="POST">
    <input type="text" name="vendor_name" placeholder="Vendor Name" required><br><br>
    <input type="text" name="drug" placeholder="Supplied Drug" required><br><br>
    <input type="text" name="warehouse" placeholder="Warehouse Source" required><br><br>
    <input type="text" name="location" placeholder="Location" required><br><br>
    <label>Supplied Date:</label><br>
<input type="date" name="supplied_date" required><br><br>

<label>Received Date:</label><br>
<input type="date" name="received_date" required><br><br>

    <button type="submit" name="submit">Add Vendor</button>
</form>

</body>
</html>