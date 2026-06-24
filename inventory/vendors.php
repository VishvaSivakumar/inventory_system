<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM vendors");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Vendor List</h2>

<a href="add_vendor.php">Add Vendor</a>

<table border="1">
<tr>
    <th>Vendor Name</th>
    <th>Drug</th>
    <th>Warehouse</th>
    <th>Location</th>
    <th>Supplied Date</th>
    <th>Received Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['vendor_name']; ?></td>
    <td><?php echo $row['supplied_drugs']; ?></td>
    <td><?php echo $row['warehouse_source']; ?></td>
    <td><?php echo $row['location']; ?></td>
    <td><?php echo $row['supplied_date']; ?></td>
    <td><?php echo $row['received_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>