<a href="add_product.php">Add Product</a> |
<a href="view_products.php">View Products</a>
<?php
include 'db.php';

if(isset($_POST['submit'])){
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $supplier = $_POST['supplier'];

    $sql = "INSERT INTO products(product_name, category, quantity, price, supplier)
            VALUES('$product_name','$category','$quantity','$price','$supplier')";

    if(mysqli_query($conn,$sql)){
        echo "Product Added Successfully";
    }
    else{
        echo "Error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Product</h2>

<form method="POST">
    Product Name:
    <input type="text" name="product_name"><br><br>

    Category:
    <input type="text" name="category"><br><br>

    Quantity:
    <input type="number" name="quantity"><br><br>

    Price:
    <input type="number" name="price"><br><br>

    Supplier:
    <input type="text" name="supplier"><br><br>

    <button type="submit" name="submit">Add Product</button>
</form>

</body>
</html>