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

    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
            padding: 20px;
        }

        h1, h2 {
            color: #2f3640;
        }

        .stats {
            background: #dcdde1;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .available {
            color: green;
            font-weight: bold;
        }

        .low {
            color: orange;
            font-weight: bold;
        }

        .out {
            color: red;
            font-weight: bold;
        }

        .back {
            display:inline-block;
            margin-bottom:20px;
            padding:8px 12px;
            background:#40739e;
            color:white;
            border-radius:6px;
            text-decoration:none;
        }
    </style>
</head>

<body>

<a href="/" class="back">⬅ Back to Home</a>

<h1>📦 Product List</h1>

<div class="stats">
    <h2>Statistics</h2>
    <p>Total products: <?php echo $totalProducts; ?></p>
    <p>Total quantity: <?php echo $totalQuantity; ?></p>
    <p>Available products: <?php echo $availableCount; ?></p>
</div>

<h2>List</h2>

<?php foreach ($products as $p): ?>

    <?php
    $status = getStockStatus($p['quantity']);
    $class = "";

    if ($status == "Available") $class = "available";
    elseif ($status == "Low stock") $class = "low";
    else $class = "out";
    ?>

    <div class="card">
        <p><strong>Name:</strong> <?php echo $p['name']; ?></p>
        <p><strong>Category:</strong> <?php echo $p['category']; ?></p>
        <p><strong>Quantity:</strong> <?php echo $p['quantity']; ?></p>
        <p class="<?php echo $class; ?>">
            <strong>Status:</strong> <?php echo $status; ?>
        </p>
    </div>

<?php endforeach; ?>

</body>
</html>