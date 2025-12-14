<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

include '../db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_name = $_POST['product_name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];
    $description = $_POST['description'];
    $supplier = $_POST['supplier'];
    
    $sql = "UPDATE products SET 
            product_name = '$product_name', 
            category = '$category', 
            price = $price, 
            stock_quantity = $stock_quantity, 
            description = '$description', 
            supplier = '$supplier' 
            WHERE product_id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header('Location: products.php');
        exit();
    } else {
        $error = 'Error: ' . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM products WHERE product_id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Ecommerce System</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="../index.php">Home</a></li>
            <li><a href="../users/users.php">Users</a></li>
            <li><a href="products.php">Products</a></li>
            <li><a href="../orders/orders.php">Orders</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Edit Product</h2>
            
            <?php if (isset($error)): ?>
                <div class="message message-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" name="product_name" value="<?php echo $product['product_name']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="Electronics" <?php if($product['category']=='Electronics') echo 'selected'; ?>>Electronics</option>
                        <option value="Fashion" <?php if($product['category']=='Fashion') echo 'selected'; ?>>Fashion</option>
                        <option value="Furniture" <?php if($product['category']=='Furniture') echo 'selected'; ?>>Furniture</option>
                        <option value="Appliances" <?php if($product['category']=='Appliances') echo 'selected'; ?>>Appliances</option>
                        <option value="Books" <?php if($product['category']=='Books') echo 'selected'; ?>>Books</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" required><?php echo $product['description']; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Supplier</label>
                    <input type="text" name="supplier" value="<?php echo $product['supplier']; ?>" required>
                </div>
                
                <button type="submit" class="btn btn-warning">Update Product</button>
                <a href="products.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>