<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include 'db.php';

// Total products
$product_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM products");
$product_count = mysqli_fetch_assoc($product_query)['total'];

// Total manufacturers
$manufacturer_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM manufacturer");
$manufacturer_count = mysqli_fetch_assoc($manufacturer_query)['total'];

// Total vendors
$vendor_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM vendors");
$vendor_count = mysqli_fetch_assoc($vendor_query)['total'];

// Low stock products
$low_stock_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM products WHERE quantity < 10");
$low_stock_count = mysqli_fetch_assoc($low_stock_query)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Pharmaceutical Supply Chain Dashboard</h1>

<a href="view_products.php">Products</a> |
<a href="manufacture.php">Manufacturers</a> |
<a href="vendors.php">Vendors</a> |
<a href="warehouse.php">Warehouse</a> |
<a href="view_stock.php">Stock</a> |
<a href="view_orders.php">Orders</a> |
<a href="view_delivery.php">Delivery</a> |
<a href="view_returns.php">Returns</a> |
<a href="logout.php">Logout</a>
<br><br>

<div class="dashboard-container">

    <div class="card">
        <h2>Total Products</h2>
        <p><?php echo $product_count; ?></p>
    </div>

    <div class="card">
        <h2>Total Manufacturers</h2>
        <p><?php echo $manufacturer_count; ?></p>
    </div>

    <div class="card">
        <h2>Total Vendors</h2>
        <p><?php echo $vendor_count; ?></p>
    </div>

    <div class="card">
        <h2>Low Stock Alerts</h2>
        <p><?php echo $low_stock_count; ?></p>
    </div>

</div>

</body>
</html>