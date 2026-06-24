<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location:login.php");
}
?>
<?php
include 'db.php';

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM products 
            WHERE product_name LIKE '%$search%' 
            OR category LIKE '%$search%'";
}
else{
    $sql = "SELECT * FROM products";
}
$result = mysqli_query($conn,$sql);
?>
<a href="add_product.php">Add Product</a> 
<a href="view_products.php">View Products</a>
<a href="logout.php">Logout</a>


<!DOCTYPE html>
<html>
<head>
    <title>View Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Product List</h2>

<form method="GET">
    <input type="text" name="search" placeholder="Search product">
    <button type="submit">Search</button>
</form>

<table border="1">
    <tr>
    <th>ID</th>
    <th>Product Name</th>
    <th>Category</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Supplier</th>
    <th>Action</th>
</tr>

    <?php
    while($row=mysqli_fetch_assoc($result)){
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['product_name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>
    <?php 
    echo $row['quantity'];

    if($row['quantity'] < 10){
        echo " ⚠ Low Stock";
    }
    ?>
</td>
        <td><?php echo $row['price']; ?></td>
        <td><?php echo $row['supplier']; ?></td>
        <td>
    
    <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>  | 
    <a href="delete_product.php?id=<?php echo $row['id']; ?>">
        Delete
    </a>
</td>
    </tr>
    <?php
    }
    ?>
</table>

</body>
</html>