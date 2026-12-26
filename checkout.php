
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$total = 0;
$items = [];

foreach ($_SESSION['cart'] as $id => $quantity) {
    $stmt = $conn->prepare(
        "SELECT name, price FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($product) {
        $product['quantity'] = $quantity;
        $product['subtotal'] = $product['price'] * $quantity;

        $total += $product['subtotal'];
        $items[] = $product;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - Hidden Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Checkout</h1>

    <h3>Order Summary</h3>

    <?php foreach ($items as $item): ?>

        <p>
            <?php echo htmlspecialchars($item['name']); ?>
            x <?php echo $item['quantity']; ?>
            = ₹<?php echo number_format($item['subtotal'], 2); ?>
        </p>

    <?php endforeach; ?>

    <h2>Total: ₹<?php echo number_format($total, 2); ?></h2>

    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>

    <p>Review your order before continuing.</p>

    <a href="cart.php">Back to Cart</a>
    <form action="place_order.php" method="POST">
    <button type="submit">Place Order</button>
</form>

</div>

</body>
</html>
