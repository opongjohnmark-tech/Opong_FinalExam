<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require 'db_connect.php';

if(!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Add Product
if(isset($_POST['add_product'])){
    $name = $_POST['name'];
    $price_refill = $_POST['price_refill'];
    $price_tank = $_POST['price_tank'];
    $price_set = $_POST['price_set'];
    $sold_count = $_POST['sold_count'];

    $img_path = '';
    if(isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK){
        $upload_dir = 'uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time().'_'.basename($_FILES['img']['name']);
        $target_file = $upload_dir . $filename;
        if(move_uploaded_file($_FILES['img']['tmp_name'], $target_file)){
            $img_path = $target_file;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products 
        (name, price_refill, price_tank, price_set, sold_count, img) 
        VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssss",$name,$price_refill,$price_tank,$price_set,$sold_count,$img_path);
    $stmt->execute();
    $stmt->close();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Update Product
if(isset($_POST['update_product'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price_refill = $_POST['price_refill'];
    $price_tank = $_POST['price_tank'];
    $price_set = $_POST['price_set'];
    $sold_count = $_POST['sold_count'];

    $image_path = '';
    if(isset($_FILES['img']) && $_FILES['img']['error'] === UPLOAD_ERR_OK){
        $upload_dir = 'uploads/';
        if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time().'_'.basename($_FILES['img']['name']);
        $target_file = $upload_dir . $filename;
        if(move_uploaded_file($_FILES['img']['tmp_name'], $target_file)){
            $image_path = $target_file;
        }
    }

    if($image_path){
        $stmt = $conn->prepare("UPDATE products SET name=?, price_refill=?, price_tank=?, price_set=?, sold_count=?, img=? WHERE id=?");
        $stmt->bind_param("ssssssi", $name, $price_refill, $price_tank, $price_set, $sold_count, $image_path, $id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, price_refill=?, price_tank=?, price_set=?, sold_count=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $price_refill, $price_tank, $price_set, $sold_count, $id);
    }

    $stmt->execute();
    $stmt->close();
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Fetch Products
$products = [];
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
    $products[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
* { box-sizing:border-box; margin:0; padding:0; }
body { font-family:Poppins,sans-serif; background:#f0f2f5; color:#333; }

header { background:#B71C1C; color:white; padding:20px; display:flex; align-items:center; justify-content:center; position:relative; box-shadow:0 4px 6px rgba(0,0,0,0.1); }
header h1 { font-size:24px; }
.logout-btn { position:absolute; right:20px; text-decoration:none; color:white; font-weight:500; padding:8px 15px; background:rgba(255,255,255,0.2); border-radius:5px; transition:0.3s; }
.logout-btn:hover { background:rgba(255,255,255,0.4); }

nav { background:#cc0000; display:flex; justify-content:center; gap:40px; padding:12px 0; box-shadow:0 2px 4px rgba(0,0,0,0.1); }
nav a { color:white; text-decoration:none; font-weight:500; padding:8px 15px; border-radius:5px; transition:0.3s; }
nav a:hover { background:rgba(255,255,255,0.2); }

.container { width:90%; margin:30px auto; }

table { width:100%; border-collapse:collapse; border-radius:10px; overflow:hidden; background:white; box-shadow:0 4px 8px rgba(0,0,0,0.05); }
th, td { padding:12px; text-align:left; }
th { background:#B71C1C; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#ffe5e5; transition:0.3s; }

input[type=text], input[type=number] { width:100px; padding:5px; border-radius:5px; border:1px solid #ccc; }
.btn { padding:5px 10px; background:#B71C1C; color:white; border:none; cursor:pointer; border-radius:5px; transition:0.3s; margin-right:5px; }
.btn:hover { background:#9f1a1a; }

img.product-img { width:50px; height:50px; object-fit:cover; border-radius:5px; }

.modal { display:none; position:fixed; z-index:999; left:0; top:0; width:100%; height:100%; overflow:auto; background:rgba(0,0,0,0.4); animation:fadeIn 0.3s; }
.modal-content { background:white; margin:10% auto; padding:20px; border-radius:10px; width:400px; text-align:center; box-shadow:0 4px 12px rgba(0,0,0,0.2); transform:translateY(-50px); animation:slideIn 0.3s forwards; }
.modal-content input[type=text], .modal-content input[type=number], .modal-content input[type=file] { width:90%; margin-bottom:10px; }
.modal-content button { margin:10px; padding:8px 20px; border:none; border-radius:5px; cursor:pointer; }
.btn-confirm { background:#B71C1C; color:white; }
.btn-cancel { background:#ccc; }

@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }
@keyframes slideIn { from {opacity:0; transform:translateY(-50px);} to {opacity:1; transform:translateY(0);} }
</style>
</head>
<body>

<header>
<h1>Admin Dashboard</h1>
<a href="logout.php" class="logout-btn">Logout</a>
</header>

<nav>
    <a href="admin.php">Dashboard</a>
    <a href="customer_orders.php">Customer Orders</a>
    <a href="customer_info.php">Customer Information</a>
</nav>

<div class="container">

<h2>Products</h2>
<button class="btn" onclick="openAddModal()">Add Product</button>
<hr>

<table>
<tr>
<th>#</th>
<th>Image</th>
<th>Name</th>
<th>Price Refill</th>
<th>Price Tank</th>
<th>Price Set</th>
<th>Sold Count</th>
<th>Action</th>
</tr>
<?php $serial = 1; ?>
<?php if($products): foreach($products as $p): ?>
<tr data-id="<?= $p['id'] ?>">
<td><?= $serial++ ?></td>
<td><?php if(!empty($p['img'])): ?><img src="<?= $p['img'] ?>" class="product-img"><?php endif; ?></td>
<td><?= $p['name'] ?></td>
<td><?= $p['price_refill'] ?></td>
<td><?= $p['price_tank'] ?></td>
<td><?= $p['price_set'] ?></td>
<td><?= $p['sold_count'] ?></td>
<td>
    <button class="btn" onclick="openUpdateModal(<?= $p['id'] ?>)">Update</button>
    <button class="btn" style="background:#F44336;" onclick="confirmDelete(<?= $p['id'] ?>)">Delete</button>
</td>
</tr>
<?php endforeach; endif; ?>
</table>
</div>

<!-- Add Product Modal -->
<div id="addModal" class="modal">
    <div class="modal-content">
        <h3>Add Product</h3>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price_refill" placeholder="Price Refill" required>
            <input type="number" step="0.01" name="price_tank" placeholder="Price Tank" required>
            <input type="number" step="0.01" name="price_set" placeholder="Price Set" required>
            <input type="number" name="sold_count" placeholder="Sold Count" required>
            <input type="file" name="img" accept="image/*" required>
            <button type="submit" name="add_product" class="btn-confirm">Add</button>
            <button type="button" onclick="closeAddModal()" class="btn-cancel">Cancel</button>
        </form>
    </div>
</div>

<!-- Update Product Modal -->
<div id="updateModal" class="modal">
    <div class="modal-content">
        <h3>Update Product</h3>
        <form id="updateForm" method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" id="update_id">
            <input type="text" name="name" id="update_name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price_refill" id="update_price_refill" placeholder="Price Refill" required>
            <input type="number" step="0.01" name="price_tank" id="update_price_tank" placeholder="Price Tank" required>
            <input type="number" step="0.01" name="price_set" id="update_price_set" placeholder="Price Set" required>
            <input type="number" name="sold_count" id="update_sold_count" placeholder="Sold Count" required>
            <input type="file" name="img" accept="image/*">
            <button type="submit" name="update_product" class="btn-confirm">Update</button>
            <button type="button" onclick="closeUpdateModal()" class="btn-cancel">Cancel</button>
        </form>
    </div>
</div>

<script>
function openAddModal(){ document.getElementById('addModal').style.display='block'; }
function closeAddModal(){ document.getElementById('addModal').style.display='none'; }

function openUpdateModal(id){
    const row = document.querySelector('tr[data-id="'+id+'"]');
    document.getElementById('update_id').value = id;
    document.getElementById('update_name').value = row.children[2].textContent;
    document.getElementById('update_price_refill').value = row.children[3].textContent;
    document.getElementById('update_price_tank').value = row.children[4].textContent;
    document.getElementById('update_price_set').value = row.children[5].textContent;
    document.getElementById('update_sold_count').value = row.children[6].textContent;

    document.getElementById('updateModal').style.display='block';
}
function closeUpdateModal(){ document.getElementById('updateModal').style.display='none'; }

function confirmDelete(id){
    if(!confirm("Are you sure you want to delete this product?")) return;
    fetch('delete_product.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'id='+id
    }).then(res=>res.text()).then(data=>{
        alert(data);
        const row = document.querySelector('tr[data-id="'+id+'"]');
        if(row) row.remove();
    });
}

window.onclick = function(event){
    if(event.target==document.getElementById('addModal')) closeAddModal();
    if(event.target==document.getElementById('updateModal')) closeUpdateModal();
}
</script>

</body>
</html>
