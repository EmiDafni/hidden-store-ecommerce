
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Welcome!</h1>

    <p>Hello, 
        <?php echo htmlspecialchars($_SESSION['user_name']); ?>!
    </p>

    <p>You have successfully logged in.</p>

    <a href="logout.php">Logout</a>

</div>

</body>
</html>
