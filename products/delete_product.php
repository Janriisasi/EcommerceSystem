<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM products WHERE product_id = $id";

if (mysqli_query($conn, $sql)) {
    header('Location: products.php');
    exit();
} else {
    echo 'Error: ' . mysqli_error($conn);
}
?>