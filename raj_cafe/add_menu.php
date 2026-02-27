<?php include 'db.php'; ?>

<form method="POST">
    Item Name: <input type="text" name="item" required><br><br>
    Price: <input type="number" name="price" required><br><br>
    <button name="add">Add Item</button>
</form>

<?php
if(isset($_POST['add'])){
    $item = $_POST['item'];
    $price = $_POST['price'];

    mysqli_query($conn, "INSERT INTO menu VALUES(NULL,'$item','$price')");
    echo "Item Added Successfully";
}
?>
