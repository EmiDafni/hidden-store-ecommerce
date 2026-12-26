
<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $email, $password);

    try {
    if ($stmt->execute()) {
        $message = "Registration successful!";
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        $message = "This email is already registered!";
    } else {
        $message = "Something went wrong. Please try again.";
    }
}

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Customer Registration</title>
</head>

    <body>

    <div class="container">

        <h1>Create Your Account</h1>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <form method="POST" action="">

            <label>Name:</label><br>
            <input type="text" name="name" required><br><br>

            <label>Email:</label><br>
            <input type="email" name="email" required><br><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Register</button>

        </form>

    </div>

</body>

</html>
