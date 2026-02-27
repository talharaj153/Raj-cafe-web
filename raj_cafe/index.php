<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Raj Cafe - Home</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
    <div class="logo">
        <img src="images/logo.png" alt="Raj Cafe">
        <span>Raj Cafe</span>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="menu.php">Menu</a>
        <a href="order.php">Order</a>
        <a href="orders.php">Orders</a>
        <a href="admin_login.php">Admin</a>
    </nav>
</header>
<!-- OFFER STRIP -->
<div class="offer-strip">
    🔥 20% OFF on All Coffee | Free Delivery Above Rs 1000 🔥
</div>


<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-content">
        <h1> Welcome to Raj,s Cafe ☕</h1>
        <p>Where Taste Meets Happiness</p>
        <a href="menu.php" class="hero-btn">Explore Menu</a>
    </div>
</section>


<!-- POPULAR ITEMS -->
<section class="popular-section">
    <h2>🍴 Popular Items</h2>

    <div class="menu-container">
    <?php
    $query = "SELECT * FROM menu LIMIT 8";
    $result = mysqli_query($conn, $query);

    if($result && mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
    ?>
        <div class="card">
            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['item_name']; ?>">
            <h3><?php echo $row['item_name']; ?></h3>
            <p>Rs <?php echo $row['price']; ?></p>
            <a href="order.php" class="btn">Order Now</a>
        </div>
    <?php
        }
    }
    ?>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
    <h2>✨ Why Choose Raj Cafe?</h2>

    <div class="why-container">
        <div class="why-box">
            <h3>🌟 Fresh Ingredients</h3>
            <p>We use only premium quality fresh ingredients.</p>
        </div>

        <div class="why-box">
            <h3>🚀 Fast Delivery</h3>
            <p>Quick and safe delivery at your doorstep.</p>
        </div>

        <div class="why-box">
            <h3>💖 Affordable Prices</h3>
            <p>Delicious food at budget-friendly prices.</p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

</body>
</html>