<?php
session_start();
require 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit();
}

// Fetch all orders
$orders = [];
$result = mysqli_query($conn, "SELECT * FROM customer_orders ORDER BY created_at DESC");
while($row = mysqli_fetch_assoc($result)){
    $orders[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Orders</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
body { font-family:Poppins,sans-serif; background:#f0f2f5; margin:0; }

header { 
    background:#B71C1C; 
    color:white; 
    padding:20px; 
    display:flex; 
    align-items:center; 
    justify-content:center; 
    position:relative; 
    box-shadow:0 4px 6px rgba(0,0,0,0.1); 
}
header h1 { font-size:24px; margin:0; }
.logout-btn { 
    position:absolute; 
    right:20px; 
    text-decoration:none; 
    color:white; 
    font-weight:500; 
    padding:8px 15px; 
    background:rgba(255,255,255,0.2); 
    border-radius:5px; 
    transition:0.3s; 
}
.logout-btn:hover { background:rgba(255,255,255,0.4); }

nav { background:#cc0000; display:flex; justify-content:center; gap:20px; padding:10px 0; }
nav a { color:white; text-decoration:none; padding:8px 15px; border-radius:5px; }
nav a:hover, nav a.active { background:rgba(255,255,255,0.2); }

.container { 
    width:90%; 
    margin:30px auto; 
    background:white; 
    padding:25px; 
    border-radius:10px; 
    box-shadow:0 4px 8px rgba(0,0,0,0.1); 
    overflow-x:auto; 
}

table { width:100%; border-collapse:collapse; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#B71C1C; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#ffe5e5; }
.status-Pending { color:#FF9800; font-weight:600; }
.status-Completed { color:#4CAF50; font-weight:600; }
.status-Cancelled { color:#F44336; font-weight:600; }
</style>
</head>
<body>
<header>
    <h1>Customer Orders</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<nav>
    <a href="admin.php">Dashboard</a>
    <a href="customer_orders.php" class="active">Customer Orders</a>
    <a href="customer_info.php">Customer Info</a>
</nav>

<div class="container">
<h2>All Orders</h2>
<table>
<tr>
<th></th>
<th>Customer</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>Product</th>
<th>Type</th>
<th>Qty</th>
<th>Payment</th>
<th>Ordered At</th>
</tr>
<?php foreach($orders as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= htmlspecialchars($o['fullname']) ?></td>
<td><?= htmlspecialchars($o['email']) ?></td>
<td><?= htmlspecialchars($o['phone']) ?></td>
<td><?= htmlspecialchars($o['address']) ?></td>
<td><?= htmlspecialchars($o['product_name']) ?></td>
<td><?= htmlspecialchars($o['product_type']) ?></td>
<td><?= $o['quantity'] ?></td>
<td><?= htmlspecialchars($o['payment_method']) ?></td>
<td><?= $o['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>
</body>
</html>