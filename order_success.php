
<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['last_order_id'])) {
    header("Location: index.php");
    exit;
}

$order_id = $_SESSION['last_order_id'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Successful - Hidden Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Order Placed Successfully!</h1>

    <p>Thank you for shopping with Hidden Store.</p>

    <h3>Your Order ID: #<?php echo (int)$order_id; ?></h3>

    <p>Your order is currently pending.</p>

    <br>

    <a href="index.php">Continue Shopping</a>

</div>

</body>
</html>
