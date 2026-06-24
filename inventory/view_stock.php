<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM warehouse_stock");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Warehouse Stock Details</h2>

<table border="1">
<tr>
    <th>Warehouse</th>
    <th>Drug</th>
    <th>Quantity</th>
    <th>Arrival</th>
    <th>Expiry</th>
    <th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['warehouse_name']; ?></td>
    <td><?php echo $row['drug_name']; ?></td>
    <td><?php echo $row['stock_quantity']; ?></td>
    <td><?php echo $row['arrival_date']; ?></td>
    <td><?php echo $row['expiry_date']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>