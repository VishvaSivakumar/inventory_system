<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $drug = $_POST['drug'];
    $location = $_POST['location'];
    $contact = $_POST['contact'];
    $supplies_to = $_POST['supplies_to'];
    $date = $_POST['date'];

    $sql = "INSERT INTO manufacturer 
(manufacturer_name, produced_drugs, location, contact, supplies_to, supplied_date)
VALUES
('$name','$drug','$location','$contact','$supplies_to','$date')";
    if(mysqli_query($conn,$sql)){
        echo "Manufacturer Added Successfully";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Manufacturer</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Manufacturer Name" required><br><br>
    <input type="text" name="drug" placeholder="Produced Drug" required><br><br>
    <input type="text" name="location" placeholder="Location" required><br><br>
    <input type="number" name="contact" placeholder="Contact" required><br><br>
    <input type="text" name="supplies_to" placeholder="Supplies To Warehouse" required><br><br>
    <input type="date" name="date" required><br><br>

    <button type="submit" name="submit">Add Manufacturer</button>
</form>

</body>
</html>