<?php
session_start();

// ENABLE ERRORS
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db_connect.php';

// Only admin can access
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Fetch all orders
$customers = [];
$sql = "SELECT * FROM customer_orders ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("SQL ERROR: " . mysqli_error($conn));
}

while ($row = mysqli_fetch_assoc($result)) {
    $customers[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Information</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
body { font-family:Poppins,sans-serif; background:#f5f5f5; margin:0; }
header { background:#B71C1C; color:white; padding:20px; display:flex; justify-content:center; align-items:center; position:relative; box-shadow:0 4px 8px rgba(0,0,0,0.1); }
header h1 { margin:0; font-size:24px; }
.logout-btn { position:absolute; right:20px; text-decoration:none; color:white; background:rgba(255,255,255,0.2); padding:8px 15px; border-radius:5px; }
nav { background:#cc0000; display:flex; justify-content:center; gap:30px; padding:12px 0; }
nav a { color:white; text-decoration:none; font-weight:500; padding:8px 15px; border-radius:5px; }
nav a:hover, nav a.active { background:rgba(255,255,255,0.2); }
.container { width:95%; max-width:1200px; margin:30px auto; background:white; padding:25px; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.1); overflow-x:auto; }
table { width:100%; border-collapse:collapse; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#B71C1C; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
</style>
</head>

<body>

<header>
    <h1>Customer Information</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</header>

<nav>
    <a href="admin.php">Dashboard</a>
    <a href="customer_orders.php">Customer Orders</a>
    <a href="customer_information.php" class="active">Customer Information</a>
</nav>

<div class="container">
<h2>All Customers</h2>

<table>
<tr>
    <th>Full Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Product</th>
    <th>Type</th>
    <th>Quantity</th>
    <th>Payment Method</th>
    <th>Order Date</th>
</tr>

<?php foreach ($customers as $c) : ?>
<tr>
    <td><?= htmlspecialchars($c['fullname']) ?></td>
    <td><?= htmlspecialchars($c['email']) ?></td>
    <td><?= htmlspecialchars($c['phone']) ?></td>
    <td><?= htmlspecialchars($c['address']) ?></td>
    <td><?= htmlspecialchars($c['product_name']) ?></td>
    <td><?= htmlspecialchars($c['product_type']) ?></td>
    <td><?= htmlspecialchars($c['quantity']) ?></td>
    <td><?= htmlspecialchars($c['payment_method']) ?></td>
    <td><?= date("F j, Y", strtotime($c['created_at'])) ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>