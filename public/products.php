<?php
$products = require __DIR__ . '/../src/Data/products.php';
require __DIR__ . '/../src/Helpers/functions.php';

$totalProducts = count($products);
$totalQuantity = getTotalQuantity($products);
$availableProducts = getAvailableProducts($products);
$availableCount = count($availableProducts);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Product List</h1>

<h2>Statistics</h2>
<ul>
    <li>Total products: <?php echo $totalProducts; ?></li>
    <li>Total quantity: <?php echo $totalQuantity; ?></li>
    <li>Available products: <?php echo $availableCount; ?></li>
</ul>

<h2>List</h2>

<?php foreach ($products as $p): ?>
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <p>Name: <?php echo $p['name']; ?></p>
        <p>Category: <?php echo $p['category']; ?></p>
        <p>Quantity: <?php echo $p['quantity']; ?></p>
        <p>Status: <?php echo getStockStatus($p['quantity']); ?></p>
    </div>
<?php endforeach; ?>

</body>
</html>