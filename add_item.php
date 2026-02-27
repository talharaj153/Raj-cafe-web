<?php
session_start();
include 'db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_FILES['image']['name'];

    move_uploaded_file($_FILES['image']['tmp_name'], "images/".$image);

    mysqli_query($conn, "INSERT INTO menu (item_name, price, image)
                         VALUES ('$name','$price','$image')");

    $msg = "Item Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Item - Raj Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>➕ Add New Menu Item</h2>

    <?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Item Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <input type="file" name="image" required>
        <button type="submit" name="add" class="btn-order">Add Item</button>
    </form>
</div>

</body>
</html>