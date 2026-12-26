
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hidden Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h2 class="logo">Hidden Store</h2>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="index.php#products">Products</a>
        <a href="cart.php">My Cart</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <span>Hello, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
   <div class="hero-banner">
    <h1>Discover Your Next Favourite</h1>
    <p>Explore our collection of amazing products at great prices.</p>
    <a href="#products">Shop Now</a>
</div>
<h2 id="products">Our Products</h2>

<div class="products">

<?php
include 'db.php';

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

while ($product = mysqli_fetch_assoc($result)) {
?>

    <div class="product-card">

    <img
    src="images/<?php echo htmlspecialchars($product['image']); ?>"
    alt="<?php echo htmlspecialchars($product['name']); ?>"
    class="product-image"
>    
    <h3><?php echo htmlspecialchars($product['name']); ?></h3>

        <p><?php echo htmlspecialchars($product['description']); ?></p>

        <h4>₹<?php echo number_format($product['price'], 2); ?></h4>
        <a href="cart.php?add=<?php echo $product['id']; ?>" class="cart-button">
    Add to Cart
</a>

    </div>

<?php
}
?>

</div>

    <br>

   
</div>

</body>
</html>
