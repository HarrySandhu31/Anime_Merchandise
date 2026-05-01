<?php
session_start();
require_once 'db_connect.php';

// Fetch all merchandise
$result = $conn->query("SELECT * FROM onepiece_merch");
$merchandise = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $merchandise[] = $row;
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
    <title>OnePiece Merchandise</title>
    <link href="style2.css" rel="stylesheet">
    <style>
        .top-nav {
            position: absolute;
            top: 30px;
            right: 40px;
            z-index: 100;
        }
        .view-cart-btn {
            color: white;
            text-decoration: none;
            font-weight: bold;
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(255, 65, 108, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }
        .view-cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 65, 108, 0.5);
            background: linear-gradient(135deg, #ff4b2b, #ff416c);
        }
        .success-msg {
            text-align: center;
            background: rgba(76, 175, 80, 0.8);
            color: white;
            padding: 15px;
            margin: 0 auto 30px auto;
            max-width: 400px;
            border-radius: 30px;
            display: <?php echo isset($_GET['added']) ? 'block' : 'none'; ?>;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            font-weight: bold;
        }
    </style>
</head>
<body class="theme-onepiece">
    <div class="top-nav">
        <a href="cart.php" class="view-cart-btn">🛒 View Cart</a>
    </div>
    
    <h1>OnePiece Merchandise</h1>
    
    <div class="success-msg">Item successfully added to your cart!</div>

    <div class="products-container">
        <?php foreach ($merchandise as $item): ?>
            <fieldset class="card">
                <header><?php echo htmlspecialchars($item['name']); ?></header>
                
                <a href="<?php echo htmlspecialchars($item['amazon_search_url']); ?>" target="_blank">
                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                </a>
                
                <aside> About this item<br><br>
                    <?php echo htmlspecialchars($item['description']); ?>
                </aside>
                
                <form action="add_to_cart.php" method="POST" style="width: 100%; margin-top: auto; display: flex; justify-content: center;">
                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                    <footer onclick="this.closest('form').submit();">ADD TO CART</footer>
                </form>
            </fieldset>
        <?php endforeach; ?>
    </div>
</body>
</html>
