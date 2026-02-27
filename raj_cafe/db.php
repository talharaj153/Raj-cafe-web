<?php
$conn = mysqli_connect("localhost", "root", "", "raj_cafe");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>