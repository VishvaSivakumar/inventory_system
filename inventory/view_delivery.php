<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM delivery");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Delivery Details</h2>

<table border="1">

<tr>
    <th>Warehouse</th>
    <th>Order ID</th>
    <th>Customer</th>
    <th>Address</th>
    <th>Drug</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['warehouse_name']; ?></td>
    <td><?php echo $row['order_id']; ?></td>
    <td><?php echo $row['customer_name']; ?></td>
    <td><?php echo $row['delivery_address']; ?></td>
    <td><?php echo $row['drugs']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>