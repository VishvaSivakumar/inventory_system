<?php
include 'db.php';

if(isset($_POST['submit'])){
    $warehouse = $_POST['warehouse'];
    $drug = $_POST['drug'];
    $return_date = $_POST['return_date'];
    $reason = $_POST['reason'];

    $sql = "INSERT INTO returns_table
    (warehouse_name, drug_name, return_date, reason)
    VALUES
    ('$warehouse','$drug','$return_date','$reason')";

    if(mysqli_query($conn,$sql)){
        echo "Return Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Return Management</h2>

<form method="POST">

<input type="text" name="warehouse" placeholder="Warehouse Name" required><br><br>

<input type="text" name="drug" placeholder="Drug Name" required><br><br>

<label>Return Date:</label><br>
<input type="date" name="return_date" required><br><br>

<input type="text" name="reason" placeholder="Reason for Return" required><br><br>

<button type="submit" name="submit">Add Return</button>

</form>

</body>
</html>