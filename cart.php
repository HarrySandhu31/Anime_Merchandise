<?php
session_start();
require_once 'db_connect.php';

$session_id = isset($_SESSION['user_session_id']) ? $_SESSION['user_session_id'] : '';

$cart_items = [];
if ($session_id) {
    $stmt = $conn->prepare("
        SELECT c.id as cart_id, c.quantity, m.name, m.image_path, m.description
        FROM cart c
        JOIN onepiece_merch m ON c.product_id = m.id
        WHERE c.session_id = ?
    ");
    $stmt->bind_param("s", $session_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>Your Shopping Cart</title>
    <link href="style2.css" rel="stylesheet">
    <style>
        .cart-container { max-width: 800px; margin: 20px auto; background: rgba(255,255,255,0.8); padding: 20px; border-radius: 10px; }
        .cart-item { display: flex; align-items: center; border-bottom: 1px solid #ccc; padding: 10px 0; }
        .cart-item img { width: 100px; height: 100px; object-fit: cover; margin-right: 20px; border-radius: 5px; }
        .cart-details { flex-grow: 1; }
        .nav-link { display: inline-block; margin-bottom: 20px; color: #333; text-decoration: none; font-weight: bold; background: #fff; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body class="theme-onepiece">
    <h1>Your Shopping Cart</h1>
    
    <div class="cart-container">
        <a href="onepieceM.php" class="nav-link">← Back to Merchandise</a>
        
        <?php if (empty($cart_items)): ?>
            <p>Your cart is empty. Start adding some merchandise!</p>
        <?php else: ?>
            <?php foreach ($cart_items as $item): ?>
                <div class="cart-item">
                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                    <div class="cart-details">
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p>Quantity: <?php echo htmlspecialchars($item['quantity']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
