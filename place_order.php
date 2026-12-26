
<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: checkout.php");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

try {
    $conn->begin_transaction();

    $items = [];
    $total = 0;

    foreach ($_SESSION['cart'] as $id => $quantity) {
        $id = (int) $id;
        $quantity = (int) $quantity;

        if ($quantity < 1) {
            throw new Exception("Invalid quantity.");
        }

        $stmt = $conn->prepare(
            "SELECT id, name, price FROM products WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $product = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$product) {
            throw new Exception("A product is unavailable.");
        }

        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare(
        "INSERT INTO orders (user_id, total) VALUES (?, ?)"
    );
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();

    $order_id = $conn->insert_id;
    $stmt->close();

    $stmt = $conn->prepare(
        "INSERT INTO order_items
        (order_id, product_id, product_name, price, quantity, subtotal)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    foreach ($items as $item) {
        $stmt->bind_param(
            "iisdid",
            $order_id,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['quantity'],
            $item['subtotal']
        );

        $stmt->execute();
    }

    $stmt->close();

    $conn->commit();

    $_SESSION['cart'] = [];
    $_SESSION['last_order_id'] = $order_id;

    header("Location: order_success.php");
    exit;

} catch (Throwable $e) {
    $conn->rollback();
    error_log($e->getMessage());

    echo "Sorry, we couldn't place your order. Please try again.";
}
?>
