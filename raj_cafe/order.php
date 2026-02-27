<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Place Order - Raj Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">

    <h2>🛒 Place Your Order</h2>

    <form method="POST">

        <label>👤 Full Name</label>
        <input type="text" name="name" placeholder="Enter your full name" required>

        <label>📞 Phone Number</label>
        <input type="text" name="phone" placeholder="03XXXXXXXXX" required>

        <label>📍 Delivery Address</label>
        <textarea name="address" placeholder="Enter complete delivery address" required></textarea>

        <label>🍴 Select Item</label>
        <select name="item" required>
            <option value="">-- Select Item --</option>

            <?php
            $items = mysqli_query($conn, "SELECT * FROM menu");
            while($row = mysqli_fetch_assoc($items)){
                echo "<option value='".$row['item_name']."'>".$row['item_name']."</option>";
            }
            ?>
        </select>

        <label>🔢 Quantity</label>
        <input type="number" name="quantity" min="1" placeholder="Enter quantity" required>

        <button type="submit" name="submit" class="btn-order">🚀 Confirm Order</button>

    </form>

</div>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $item = $_POST['item'];
    $quantity = $_POST['quantity'];

    mysqli_query($conn, "INSERT INTO orders (name, phone, address, item, quantity)
                         VALUES ('$name','$phone','$address','$item','$quantity')");

    echo "<script>alert('Order Placed Successfully! 🎉');</script>";
}
?>

</body>
</html>