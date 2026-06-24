<?php
include 'db.php';

$result = mysqli_query($conn,"SELECT * FROM manufacturer");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Manufacturer List</h2>

<a href="add_manufacture.php">Add Manufacturer</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Drug</th>
    <th>Location</th>
    <th>Contact</th>
    <th>Supplies To</th>
    <th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['manufacturer_name']; ?></td>
<td><?php echo $row['produced_drugs']; ?></td>
<td><?php echo $row['location']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['supplies_to']; ?></td>
<td><?php echo $row['supplied_date']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>