<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM warehouse");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Warehouse Details</h2>

<a href="add_warehouse.php">Add Warehouse</a>

<table border="1">
<tr>
    <th>Manufacturer</th>
    <th>Drug</th>
    <th>Supplied By</th>
    <th>Supplies To</th>
    <th>Supplied Date</th>
    <th>Received Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['manufacturer_name']; ?></td>
    <td><?php echo $row['stored_drugs']; ?></td>
    <td><?php echo $row['supplied_by']; ?></td>
    <td><?php echo $row['supplies_to']; ?></td>
    <td><?php echo $row['supplied_date']; ?></td>
    <td><?php echo $row['received_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>