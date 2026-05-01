<?php
session_start();
require_once 'db_connect.php';

// Generate a simple session ID if one doesn't exist
if (!isset($_SESSION['user_session_id'])) {
    $_SESSION['user_session_id'] = session_id();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);
    $session_id = $_SESSION['user_session_id'];

    // Check if item already exists in cart for this user
    $check_stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
    $check_stmt->bind_param("si", $session_id, $product_id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();

    if ($result->num_rows > 0) {
        // Item exists, update quantity
        $row = $result->fetch_assoc();
        $new_qty = $row['quantity'] + 1;
        $update_stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $new_qty, $row['id']);
        $update_stmt->execute();
        $update_stmt->close();
    } else {
        // New item, insert into cart
        $insert_stmt = $conn->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("si", $session_id, $product_id);
        $insert_stmt->execute();
        $insert_stmt->close();
    }
    
    $check_stmt->close();
    
    // Redirect back to the products page
    header("Location: onepieceM.php?added=success");
    exit();
} else {
    // If not a POST request, redirect back
    header("Location: onepieceM.php");
    exit();
}
$conn->close();
?>
