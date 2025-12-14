<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../db.php';

$id = $_GET['id'];

$sql = "DELETE FROM orders WHERE order_id = $id";

if (mysqli_query($conn, $sql)) {
    header('Location: orders.php');
    exit();
} else {
    echo 'Error: ' . mysqli_error($conn);
}
?>