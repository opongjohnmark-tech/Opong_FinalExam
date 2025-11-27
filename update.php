<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])){
    echo "Unauthorized";
    exit();
}

if(isset($_POST['id'], $_POST['price_refill'], $_POST['price_tank'], $_POST['price_set'], $_POST['sold_count'])){
    $id = intval($_POST['id']);
    $price_refill = $_POST['price_refill'];
    $price_tank   = $_POST['price_tank'];
    $price_set    = $_POST['price_set'];
    $sold_count   = intval($_POST['sold_count']);

    $stmt = $conn->prepare("UPDATE products SET price_refill=?, price_tank=?, price_set=?, sold_count=? WHERE id=?");
    $stmt->bind_param("sssii", $price_refill, $price_tank, $price_set, $sold_count, $id);
    if($stmt->execute()){
        echo "Product updated successfully.";
    } else {
        echo "Error updating product.";
    }
    $stmt->close();
} else {
    echo "Invalid request.";
}
?>