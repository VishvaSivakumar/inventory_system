<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM returns_table");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Return Details</h2>

<table border="1">

<tr>
    <th>Warehouse</th>
    <th>Drug</th>
    <th>Return Date</th>
    <th>Reason</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['warehouse_name']; ?></td>
    <td><?php echo $row['drug_name']; ?></td>
    <td><?php echo $row['return_date']; ?></td>
    <td><?php echo $row['reason']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>