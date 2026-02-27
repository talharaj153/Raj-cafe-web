<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>All Orders - Raj Cafe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="orders-container">

    <h2>📦 Customer Orders</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Item</th>
            <th>Qty</th>
            <th>Address</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['item']; ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td><?php echo $row['address']; ?></td>
        </tr>

        <?php } ?>
    </table>

</div>

</body>
</html>