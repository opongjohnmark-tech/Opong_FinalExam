<?php
session_start();


require 'db_connect.php';



$products = [];
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("SQL Query Error: " . mysqli_error($conn));
}
while ($row = mysqli_fetch_assoc($result)) {
    $row['price_refill_raw'] = preg_replace('/[^0-9.]/', '', $row['price_refill']);
$row['price_tank_raw']   = preg_replace('/[^0-9.]/', '', $row['price_tank']);
$row['price_set_raw']    = preg_replace('/[^0-9.]/', '', $row['price_set']);

    $products[] = $row;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>LPG Store</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>

#mobileErrorModal {
    width: 300px;
    text-align: center;
    padding: 20px;
    border-radius: 12px;
    background: white;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.7);
    opacity: 0;
    z-index: 2500;
    transition: 0.3s;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
}

#mobileErrorModal.show {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

/* Make the select arrow bigger */
select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 25px; /* Adjust arrow size */
    padding-right: 40px; /* space for arrow */
}

:root {
    --red: #FF0000;
    --light-bg: #F5F5F5;
    --white: #FFF;
    --highlight: #D52B1E;
}

body {
    font-family: Poppins, sans-serif;
    margin: 0;
    background: var(--light-bg);
    scroll-behavior: smooth;
}

.solar-header {
    background: #B71C1C;
    padding: 15px 60px;
    position: sticky;
    top: 0;
    z-index: 999;
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.solar-nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-menu {
    list-style: none;
    display: flex;
    gap: 30px;
    margin: 0;
    padding: 0;
}

/* LOGO - remove zoom effect */
.solar-nav img:hover {
    transform: none;
}

/* HERO IMAGE - remove zoom effect */
.hero-right img:hover {
    transform: none;
}

/* PRODUCT CARD - remove zoom animation */
.product-card {
    transition: box-shadow 0.2s ease; 
}

.product-card:hover {
    transform: none;
    box-shadow: 0 6px 16px rgba(0,0,0,0.18); /* subtle highlight only */
}

.nav-menu li {
    display: inline-block;
}

.nav-menu a {
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 25px;
    font-weight: 600;
    color: #fff;
    background: rgba(255, 255, 255, 0.1);
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

.nav-menu a:hover,
.nav-menu a.active {
    background: #fff;
    color: #B71C1C;
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.solar-nav img {
    border-radius: 50%;
    width: 55px;
    height: 55px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    transition: transform 0.3s ease;
}

.solar-hero {
    width: 90%;
    max-width: 1200px;
    margin: 60px auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    padding: 40px;
    background: linear-gradient(135deg, #FFEBEE, #FFCDD2);
    border-radius: 25px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    align-items: center;
    position: relative;
}

.hero-left h1 {
    font-size: 50px;
    color: #B71C1C;
    margin-bottom: 20px;
}

.hero-left p {
    font-size: 18px;
    color: #333;
    line-height: 1.6;
    margin-bottom: 25px;
}

.btn-hero {
    padding: 12px 30px;
    background: #D32F2F;
    color: #fff;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    transition: 0.3s;
}

.btn-hero:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}

/* HERO IMAGE */
.hero-right img {
    width: 100%;
    height: 100%;
    max-height: 400px;
    object-fit: cover;
    border-radius: 25px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    transition: 0.5s;
}

#products {
    width: 90%;
    margin: 50px auto;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
}

.product-card {
    background: white;
    padding: 15px;
    border-radius: 15px;
    text-align: center;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
    transition: 0.2s;
}

.product-card:hover {
    transform: translateY(-6px);
}

.product-card.active {
    border: 3px solid #D32F2F;
}

/* PRODUCT CARD IMAGE */
.product-card img {
    width: 100%;
    height: 160px;       
    object-fit: cover;   
    border-radius: 12px;
    background: #f2f2f2;
}



/* MODAL IMAGE */
#productImage {
    width: 180px;
    height: 180px;
    object-fit: cover;
    margin: 0 auto 10px;
    display: block;
    border-radius: 12px;
}

.overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    display: none;
    z-index: 1900;
}

.overlay.show {
    display: block;
}

.buy-panel {
    position: fixed;
    top: 50%;
    left: 50%;
    width: 360px;
    max-height: 90vh; /* prevent modal from exceeding viewport height */
    overflow-y: auto; /* enable scrolling if content is tall */
    transform: translate(-50%, -50%) scale(0.7);
    background: white;
    padding: 20px 25px;
    border-radius: 15px;
    visibility: hidden;
    opacity: 0;
    transition: 0.25s;
    z-index: 2000;
    text-align: left;
}

/* Overlay stays behind the modal */
.overlay.show {
    display: block;
    z-index: 1900;
}

.buy-panel.show {
    visibility: visible;
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

.close-btn {
    background: transparent;
    border: none;
    font-size: 26px;
    position: absolute;
    right: 12px;
    top: 6px;
    cursor: pointer;
}

.btn,
.option-btn {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    background: var(--red);
    color: white;
}

input,
select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

#successModal {
    width: 300px;
    text-align: center;
    padding: 20px;
    border-radius: 12px;
    background: white;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.7);
    opacity: 0;
    z-index: 2500;
    transition: 0.3s;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
}

#successModal.show {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

#loginModal {
    width: 300px;
    padding: 20px;
    border-radius: 15px;
    background: white;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) scale(0.7);
    opacity: 0;
    z-index: 2000;
    transition: 0.25s;
    text-align: center;
}

#loginModal.show {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1);
}

#contact h2 {
    color: #B71C1C;
    margin-bottom: 20px;
}

#contact p {
    margin: 10px 0;
    font-size: 16px;
    line-height: 1.5;
}

#contact a {
    color: #D32F2F;
    text-decoration: none;
}

#contact a:hover {
    text-decoration: underline;
}

/* ============= MOBILE RESPONSIVE FIXES ============= */
@media (max-width: 900px) {
    .solar-header {
        padding: 12px 25px;
    }

    .nav-menu {
        gap: 10px;
    }

    .nav-menu a {
        padding: 8px 15px;
        font-size: 14px;
    }

    .solar-nav img {
        width: 45px;
        height: 45px;
    }

    .solar-hero {
        grid-template-columns: 1fr;
        padding: 20px;
        margin: 20px auto;
        gap: 20px;
        text-align: center;
    }

    .hero-left h1 {
        font-size: 32px;
    }

    .hero-left p {
        font-size: 15px;
    }

    .hero-right img {
        max-height: 260px;
    }
}

@media (max-width: 768px) {
    .products {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .product-card {
        padding: 12px;
    }

    .product-card h3 {
        font-size: 18px;
    }

    .product-card p {
        font-size: 14px;
    }

    .product-card img {
        height: 200px;
    }

    .buy-panel {
        width: 90%;
        padding: 15px;
    }

    #productImage {
        width: 130px;
        height: 130px;
    }

    input,
    select {
        padding: 8px;
        font-size: 14px;
    }

    .btn {
        padding: 10px;
        font-size: 15px;
    }

    #successModal,
    #loginModal {
        width: 90%;
    }
}

@media (max-width: 480px) {
    .solar-header {
        padding: 10px 15px;
    }

    .nav-menu {
        gap: 5px;
    }

    .nav-menu a {
        padding: 6px 12px;
        font-size: 13px;
    }

    .solar-hero {
        padding: 15px;
    }

    .hero-left h1 {
        font-size: 26px;
    }

    .hero-left p {
        font-size: 14px;
    }

    .product-card img {
        height: 170px;
    }

    .btn-hero {
        padding: 10px 20px;
        font-size: 14px;
    }

    #contact {
        padding: 20px;
    }

    #contact p {
        font-size: 14px;
    }
}
</style>

</head>
<body>

<div id="overlay" class="overlay"></div>

<header class="solar-header">
  <nav class="solar-nav">
    <image src="https://scontent.fdvo6-1.fna.fbcdn.net/v/t1.15752-9/582217533_1478491699920551_477471793841657789_n.png?_nc_cat=102&ccb=1-7&_nc_sid=0024fc&_nc_eui2=AeF0ISRJ2Er0_hJflbJ63fuTBvk0CGYujw8G-TQIZi6PD8LL-t_G7MaA82PMYM3b0HQ5RVwUOBGpxuQcFlDG0SQd&_nc_ohc=U0X4hfLwcMUQ7kNvwGN8x-j&_nc_oc=AdmrLAB1Y2ZsSzlmzyyqLnYtPAjujAVpCXTAUlmGnfw_emVF9XZvk-K18m-veCVyAJQ&_nc_zt=23&_nc_ht=scontent.fdvo6-1.fna&oh=03_Q7cD3wH-Im8pZnU30LdImhAyr-S7WNtATBkDyTG4xEpKNUVTYQ&oe=6944666C" height="55" alt="Logo">
  <ul class="nav-menu">
  <li><a id="navHome" class="active" href="#home">Home</a></li>
  <li><a id="navProducts" href="#products">Products</a></li>
  <li><a id="navContact" href="#contact">Contact</a></li>
<?php if(isset($_SESSION['user'])): ?>
    <li><a href="logout.php">Logout</a></li>
<?php else: ?>
    <li><a href="login.php">Login</a></li>
<?php endif; ?>


</ul>


  </nav>
</header>

<section id="home" class="solar-hero">
  <div class="hero-left">
    <h1>A&A MANUVA LPG CENTER</h1>
    <p>Owned and managed by Mr./Mrs. Manuva, our station offers safe, reliable, and efficient LPG refilling services. Trust Manuva LPG Refilling Station for all your fuel needs!</p>
    <a href="#products" id="viewProductsBtn" class="btn-hero">View Products</a>
  </div>
  <div class="hero-right">
    <image src="https://scontent.fdvo2-2.fna.fbcdn.net/v/t1.15752-9/577231125_1221864409801700_4702458929312981284_n.jpg?stp=dst-jpg_s480x480_tt6&_nc_cat=107&ccb=1-7&_nc_sid=0024fc&_nc_eui2=AeH0Eg0LzEpTi1NCc4fTjrgG2_fxjiw5kdfb9_GOLDmR11YIXRx5mngFdUiETLL0P15rEXHhUOI2O-7ATtGufdLC&_nc_ohc=kYnZVtXWnx0Q7kNvwH-il5d&_nc_oc=AdkHULznPL4WdjE9VpYlCLEso_K9Y7dqzz3M0Q_TdUs5ELfVlw0NMO44krrz9ixpjv8&_nc_ad=z-m&_nc_cid=1066&_nc_zt=23&_nc_ht=scontent.fdvo2-2.fna&oh=03_Q7cD3wHs4sXGdhc1c8yxKDh6zvZjhfHWVm5_L-mqompyw-awvg&oe=694399F7" alt="Hero Image">
  </div>
</section>

<section id="products">
  <h2>Our Products</h2>
  <div class="products">
    <?php foreach($products as $p): ?>
      <div class="product-card" onclick="<?= isset($_SESSION['user']) ? "openBuyPanel('{$p['id']}','".addslashes($p['name'])."','{$p['price_refill']}','{$p['price_tank']}','{$p['price_set']}','".addslashes($p['img'])."', this)" : "openLoginModal()" ?>">
          <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
          <h3><?= htmlspecialchars($p['name']) ?></h3>
          <p>Refill: <?= htmlspecialchars($p['price_refill']) ?> | Tank: <?= htmlspecialchars($p['price_tank']) ?> | Set: <?= htmlspecialchars($p['price_set']) ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<div id="mobileErrorModal">
  <p>Mobile number must be exactly 11 digits.</p>
  <button class="btn" onclick="closeMobileErrorModal()">Okay</button>
</div>

<div id="buyPanel" class="buy-panel" role="dialog" aria-modal="true">
<button class="close-btn" onclick="closeBuyPanel()">×</button>
<h3 id="productName"></h3>
<image id="productImage" alt="">
<form method="POST" id="orderForm">
<input type="hidden" name="product_name" id="hiddenProductName">
<label>Type</label>
<select name="type" id="productType" required>
<option value="Refill">Refill</option>
<option value="Tank">Tank</option>
<option value="Set">Set</option>
</select>
<label>Quantity</label>
<input type="number" name="quantity" min="1" value="1" class="qty-input" required>

<label>Mobile Number</label>
<input type="text" name="mobile" placeholder="09XXXXXXXXX" required>
<label>Delivery Address</label>
<input type="text" name="address" placeholder="Enter your address" required>
<label>Payment Method</label>
<select name="payment" required>
<option value="Cash">Cash</option>
</select>
<button class="btn" type="submit" name="place_order">Place Order</button>
</form>
</div>

<div id="successModal">
<p>Order Placed Successfully!</p>
<button class="btn" onclick="document.getElementById('successModal').classList.remove('show')">Okay</button>
</div>

<div id="loginModal">
<button class="close-btn" onclick="closeLoginModal()">×</button>
<h3>Please Log In</h3>
<p>You must log in to place an order.</p>
<button class="btn" onclick="location.href='login.php'">Go to Login</button>
</div>

<script>
    
let activeProductCard = null;

function openBuyPanel(id, name, refill, tank, set, image, cardElement) {
    if(activeProductCard) activeProductCard.classList.remove("active");
    activeProductCard = cardElement;
    activeProductCard.classList.add("active");

    document.getElementById("productImage").src = image;
    document.getElementById("productImage").alt = name;
    document.getElementById("productName").innerText = name;
    document.getElementById("hiddenProductName").value = name;

    document.getElementById("productType").value = "Refill";
    document.querySelector("input[name='quantity']").value = 1;

    document.getElementById("buyPanel").classList.add("show");
    document.getElementById("overlay").classList.add("show");
}

function closeBuyPanel() {
    document.getElementById("buyPanel").classList.remove("show");
    document.getElementById("overlay").classList.remove("show");
    if(activeProductCard) activeProductCard.classList.remove("active");
    activeProductCard = null;
}

function openLoginModal() {
    document.getElementById("loginModal").classList.add("show");
    document.getElementById("overlay").classList.add("show");
}

function closeLoginModal() {
    document.getElementById("loginModal").classList.remove("show");
    document.getElementById("overlay").classList.remove("show");
}

document.getElementById("overlay").addEventListener("click", function() {
    closeBuyPanel();
    closeLoginModal();
});

// Highlight nav on scroll only if user hasn't clicked
let userClickedNav = false;

window.addEventListener('scroll', function() {
    if(userClickedNav) return; // skip scroll-based highlight after click

    const productsSection = document.getElementById('products');
    const scrollPos = window.scrollY + 200;
    if (scrollPos >= productsSection.offsetTop) {
        clearNavActive();
        document.getElementById('navProducts').classList.add('active');
    } else {
        clearNavActive();
        document.getElementById('navHome').classList.add('active');
    }
});
    
    // Contact nav click
document.getElementById('navContact').addEventListener('click', function(e){
    e.preventDefault();
    scrollToSection('contact', true);
});

// Scroll-based highlight update
window.addEventListener('scroll', function() {
    if(userClickedNav) return;

    const productsSection = document.getElementById('products');
    const contactSection = document.getElementById('contact');
    const scrollPos = window.scrollY + 200;

    if (scrollPos >= contactSection.offsetTop) {
        clearNavActive();
        document.getElementById('navContact').classList.add('active');
    } else if (scrollPos >= productsSection.offsetTop) {
        clearNavActive();
        document.getElementById('navProducts').classList.add('active');
    } else {
        clearNavActive();
        document.getElementById('navHome').classList.add('active');
    }
});

// Allow ONLY numbers in mobile number field
document.addEventListener("DOMContentLoaded", () => {
    const mobileInput = document.querySelector("input[name='mobile']");

    mobileInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, ""); // remove non-numeric
        
      

    });
});

// Mobile number validation for order form
document.addEventListener("DOMContentLoaded", () => {
    const orderForm = document.getElementById("orderForm");
    const mobileInput = orderForm.querySelector("input[name='mobile']");
    const mobileErrorModal = document.getElementById("mobileErrorModal");

    // Allow only numbers
    mobileInput.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, "");
    });

    // Validate on form submit
    orderForm.addEventListener("submit", function(e) {
        const mobile = mobileInput.value.trim();
        if(mobile.length !== 11) {
            e.preventDefault();
            mobileErrorModal.classList.add("show");
            mobileInput.focus();
        }
    });
});

// Close mobile error modal
function closeMobileErrorModal() {
    document.getElementById("mobileErrorModal").classList.remove("show");
}

// Smooth scroll to section when clicking nav links
function scrollToSection(id, updateClick = true) {
    const target = document.getElementById(id);
    if (!target) return;

    const offset = 70; // offset for sticky header
    const topPos = target.offsetTop - offset;

    window.scrollTo({
        top: topPos,
        behavior: 'smooth'
    });

    if(updateClick) {
        userClickedNav = true;
        clearNavActive();
        document.getElementById(`nav${id.charAt(0).toUpperCase() + id.slice(1)}`).classList.add('active');
    }
}

// Remove 'active' from all nav items
function clearNavActive() {
    const navItems = document.querySelectorAll('.nav-menu a');
    navItems.forEach(item => item.classList.remove('active'));
}


document.querySelectorAll('.nav-menu a').forEach(nav => {
    nav.addEventListener('click', function(e) {

        const href = this.getAttribute('href');

   
        if (href === "logout.php" || href === "login.php") {
            return;
        }

       
        if (href.startsWith("#")) {
            e.preventDefault();
            const targetId = href.substring(1);
            scrollToSection(targetId, true);
        }
    });
});


// Scroll-based active highlight (only if user hasn't clicked)
window.addEventListener('scroll', function() {
    if(userClickedNav) return; // skip if user clicked nav

    const scrollPos = window.scrollY + 200;
    const sections = ['home', 'products', 'contact'];

    let currentSection = 'home';
    sections.forEach(sec => {
        const sectionEl = document.getElementById(sec);
        if(sectionEl && scrollPos >= sectionEl.offsetTop) {
            currentSection = sec;
        }
    });

    clearNavActive();
    document.getElementById(`nav${currentSection.charAt(0).toUpperCase() + currentSection.slice(1)}`).classList.add('active');
});



</script>

<section id="contact" style="width:90%; max-width:600px; margin:50px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 4px 15px rgba(0,0,0,0.15);">
  <h2>Contact</h2>
  <p><strong>Phone:</strong> 09634600608</p>
  <p><strong>Facebook:</strong> 
  <a href="https://www.facebook.com/eunicemanuva" target="_blank">fb.com/eunicemanuva</a>
</p>

</section>


</body>
</html>