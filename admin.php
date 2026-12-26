
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT is_admin FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || $user['is_admin'] != 1) {
    die("Access denied. Admins only.");
}

$products = mysqli_query($conn, "SELECT * FROM products");
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
$users = mysqli_query($conn, "SELECT id, name, email FROM users");

$product_count = mysqli_num_rows($products);
$order_count = mysqli_num_rows($orders);
$user_count = mysqli_num_rows($users);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hidden Store Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="admin-container">

    <div class="admin-header">
        <h1>Hidden Store</h1>
        <p>Admin Dashboard | Welcome, Administrator!</p>
        <a class="admin-button" href="index.php">Visit Store</a>
        <a class="admin-button" href="manage_products.php">Manage Products</a>
        <a class="admin-button" href="logout.php">Logout</a>
    </div>

    <div class="admin-stats">
        <div class="admin-card">
            <h3>Total Products</h3>
            <h2><?php echo $product_count; ?></h2>
        </div>

        <div class="admin-card">
            <h3>Total Orders</h3>
            <h2><?php echo $order_count; ?></h2>
        </div>

        <div class="admin-card">
            <h3>Registered Users</h3>
            <h2><?php echo $user_count; ?></h2>
        </div>
    </div>

    <div class="admin-section">
        <h2>Product Overview</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
            </tr>

            <?php while ($p = mysqli_fetch_assoc($products)): ?>
            <tr>
                <td><?php echo $p['id']; ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td>₹<?php echo number_format($p['price'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="admin-section">
        <h2>Recent Orders</h2>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User ID</th>
                <th>Total Amount</th>
                <th>Status</th>
            </tr>

            <?php while ($o = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td>#<?php echo $o['id']; ?></td>
                <td><?php echo $o['user_id']; ?></td>
                <td>₹<?php echo number_format($o['total'], 2); ?></td>
                <td><?php echo htmlspecialchars($o['status']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="admin-section">
        <h2>Registered Users</h2>
        <table>
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>

            <?php while ($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td><?php echo $u['id']; ?></td>
                <td><?php echo htmlspecialchars($u['name']); ?></td>
                <td><?php echo htmlspecialchars($u['email']); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <p style="text-align:center; color:#6844bd;">
        © 2026 Hidden Store | Admin Panel
    </p>

</div>
</body>
</html>

