<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $size = htmlspecialchars($_POST['size']);
    $address = htmlspecialchars($_POST['address']);
    $shoe_name = htmlspecialchars($_POST['shoe_name']);
    $shoe_price = htmlspecialchars($_POST['shoe_price']);
    
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "Shoe";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("INSERT INTO orders (name, phone, shoe_name, shoe_price, size, address) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $phone, $shoe_name, $shoe_price, $size, $address);

    if (!$stmt->execute()) {
        die("Error saving order: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - StepUp Shoes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .success-container {
            max-width: 600px;
            margin: 5rem auto;
            background: var(--card-bg);
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
        }
        .success-icon {
            font-size: 4rem;
            color: #10b981;
            margin-bottom: 1rem;
        }
        .order-details {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
            text-align: left;
        }
        .order-details p {
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">StepUp.</a>
            <ul class="nav-links">
                <li><a href="index.php#mens">Men</a></li>
                <li><a href="index.php#ladies">Ladies</a></li>
                <li><a href="index.php#kids">Kids</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="success-container">
            <div class="success-icon">✓</div>
            <h2>Order Placed Successfully!</h2>
            <p>Thank you for your purchase, <?php echo $name; ?>.</p>
            
            <div class="order-details">
                <p><strong>Item:</strong> <?php echo $shoe_name; ?></p>
                <p><strong>Size:</strong> UK <?php echo $size; ?></p>
                <p><strong>Total:</strong> <?php echo $shoe_price; ?></p>
                <p><strong>Phone:</strong> <?php echo $phone; ?></p>
                <p><strong>Shipping to:</strong> <?php echo $address; ?></p>
            </div>
            
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> StepUp Shoes. All rights reserved.</p>
    </footer>
</body>
</html>
