<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])){
    echo "Unauthorized";
    exit();
}

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        echo "Product deleted successfully.";
    } else {
        echo "Error deleting product.";
    }
    $stmt->close();
} else {
    echo "Invalid request.";
}
?>