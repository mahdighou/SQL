<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <nav>
            <p>Welcome, <?php echo $_SESSION['user_name']; ?>!</p>
            <ul>
                <li><a href="index.php">Products</a></li>
                <li><a href="../cart.php">Cart</a></li>
                <li><a href="../auth/logout.php">Logout</a></li>
            </ul>
        </nav>

        <h2>Products</h2>
        <div class="products">
            <?php while ($product = $result->fetch_assoc()): ?>
                <div class="product">
                    <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
                    <h3><?php echo $product['name']; ?></h3>
                    <p><?php echo $product['description']; ?></p>
                    <p class="price">$<?php echo $product['price']; ?></p>
                    <a href="order.php?id=<?php echo $product['id']; ?>" class="buy-btn">Buy</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
