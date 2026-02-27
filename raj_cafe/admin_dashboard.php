<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>👑 Welcome Admin</h2>

    <a href="add_item.php" class="btn">➕ Add Menu Item</a>
    <br><br>
    <a href="orders_list.php" class="btn">📦 View Orders</a>
    <br><br>
    <a href="logout.php" class="btn" style="background:red;">🚪 Logout</a>
</div>

</body>
</html>