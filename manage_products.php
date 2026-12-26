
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
$admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$admin || $admin['is_admin'] != 1) {
    die("Access denied.");
}

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $image = trim($_POST['image']);

    if ($name !== "" && $price > 0) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO products (name, description, price, image)
             VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssds",
            $name, $description, $price, $image);
        mysqli_stmt_execute($stmt);
    }

    header("Location: manage_products.php");
    exit;
}

if (isset($_POST['delete'])) {
    $id = (int) $_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM products WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    header("Location: manage_products.php");
    exit;
}

if (isset($_POST['edit'])) {
    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float) $_POST['price'];
    $image = trim($_POST['image']);

    if ($name !== "" && $price > 0) {
        $stmt = mysqli_prepare($conn,
            "UPDATE products SET name=?, description=?, price=?, image=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssdsi",
            $name, $description, $price, $image, $id);
        mysqli_stmt_execute($stmt);
    }

    header("Location: manage_products.php");
    exit;
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Manage Products</h1>

    <h2>Add New Product</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Product name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" name="price" placeholder="Price" min="0.01" step="0.01" required>
        <input type="text" name="image" placeholder="Image filename (e.g. headphones.jpg)">
        <button type="submit" name="add">Add Product</button>
    </form>

    <hr>

    <h2>Existing Products</h2>

    <?php while ($p = mysqli_fetch_assoc($products)): ?>
        <form method="POST">
            <h3>Product ID: <?php echo $p['id']; ?></h3>

            <input type="hidden" name="id" value="<?php echo $p['id']; ?>">

            <input type="text" name="name"
                value="<?php echo htmlspecialchars($p['name']); ?>" required>

            <textarea name="description"><?php echo htmlspecialchars($p['description']); ?></textarea>

            <input type="number" name="price"
                value="<?php echo $p['price']; ?>" min="0.01" step="0.01" required>

            <input type="text" name="image"
                value="<?php echo htmlspecialchars($p['image']); ?>">

            <button type="submit" name="edit">Save Changes</button>
            <button type="submit" name="delete"
                onclick="return confirm('Delete this product?')">Delete Product</button>
        </form>
        <hr>
    <?php endwhile; ?>

    <a href="admin.php">Back to Admin Dashboard</a>
</div>
</body>
</html>
