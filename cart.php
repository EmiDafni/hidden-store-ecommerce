
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_GET['remove'])) {
    $product_id = (int) $_GET['remove'];

    unset($_SESSION['cart'][$product_id]);

    header("Location: cart.php");
    exit;
}
if (isset($_GET['add'])) {
    $product_id = (int) $_GET['add'];

    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['cart'][$product_id] =
            ($_SESSION['cart'][$product_id] ?? 0) + 1;
    }

    $stmt->close();

    header("Location: cart.php");
    exit;
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Your Shopping Cart</h1>

    <?php if (empty($_SESSION['cart'])): ?>

        <p>Your cart is empty!</p>

    <?php else: ?>

        <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>

            <?php
            $stmt = $conn->prepare(
                "SELECT name, price FROM products WHERE id = ?"
            );
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $product = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$product) {
                continue;
            }

            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
            ?>

            <p>
    <?php echo htmlspecialchars($product['name']); ?>
    x <?php echo $quantity; ?>
    = ₹<?php echo number_format($subtotal, 2); ?>

    <a href="cart.php?remove=<?php echo $id; ?>">
        Remove
    </a>
</p>

        <?php endforeach; ?>

        <h3>Total: ₹<?php echo number_format($total, 2); ?></h3>
        <a href="checkout.php">Proceed to Checkout</a>

    <?php endif; ?>

    <br>
    <a href="index.php">Continue Shopping</a>

</div>

</body>
</html>
