<?php
require_once 'config/db.php';
require_once 'config/session.php';

$id = $_GET['id'];
$seller_id = getCurrentSellerId();


$stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $stmt->bind_param("ii", $id, $seller_id);
    
    // Jalankan pernyataan SQL
    if ($stmt->execute()) {
        header('Location: dashboard.php');
    }

?>