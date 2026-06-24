<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $supplier = $_POST['supplier'];

    $update_sql = "UPDATE products 
                   SET product_name='$product_name',
                       category='$category',
                       quantity='$quantity',
                       price='$price',
                       supplier='$supplier'
                   WHERE id=$id";

    if(mysqli_query($conn,$update_sql)){
        header("Location:view_products.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
</head>
<body>

<h2>Edit Product</h2>

<form method="POST">
    Product Name:
    <input type="text" name="product_name" value="<?php echo $row['product_name']; ?>"><br><br>

    Category:
    <input type="text" name="category" value="<?php echo $row['category']; ?>"><br><br>

    Quantity:
    <input type="number" name="quantity" value="<?php echo $row['quantity']; ?>"><br><br>

    Price:
    <input type="number" name="price" value="<?php echo $row['price']; ?>"><br><br>

    Supplier:
    <input type="text" name="supplier" value="<?php echo $row['supplier']; ?>"><br><br>

    <button type="submit" name="update">Update Product</button>
</form>

</body>
</html>