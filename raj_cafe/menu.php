<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Menu - Raj Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<section class="menu-hero">
    <h1>🍽️ Our Delicious Menu</h1>
    <p>Fresh • Tasty • Made With Love</p>

    <input type="text" id="menuSearch" placeholder="🔍 Search your favorite item..." onkeyup="searchMenu()">
</section>

<div class="menu-container" id="menuList">

<?php
$result = mysqli_query($conn, "SELECT * FROM menu");

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>

    <div class="card">
        <div class="img-box">
            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['item_name']; ?>">
        </div>

        <div class="card-content">
            <h3><?php echo $row['item_name']; ?></h3>
            <p class="price">Rs <?php echo $row['price']; ?></p>
            <a href="order.php" class="btn">Order Now</a>
        </div>
    </div>

<?php
    }
} else {
    echo "<p style='color:white;'>No menu items found.</p>";
}
?>

</div>

<script>
function searchMenu(){
    let input = document.getElementById("menuSearch").value.toUpperCase();
    let cards = document.getElementsByClassName("card");

    for(let i=0;i<cards.length;i++){
        let name = cards[i].getElementsByTagName("h3")[0];
        cards[i].style.display =
        name.innerText.toUpperCase().includes(input) ? "block" : "none";
    }
}
</script>

</body>
</html>