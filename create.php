<?php

require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $stock = $_POST['stock'] ?? '';

    if (
        $name === '' ||
        !is_numeric($price) ||
        $price < 0 ||
        filter_var($stock, FILTER_VALIDATE_INT) === false ||
        $stock < 0
    ) {
        $error = 'Invalid product data.';
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO products (name, price, stock)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$name, $price, $stock]);

        header('Location: index.php');
        exit;
    }
}

?>

<h1>Add Product</h1>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Price:</label>
    <input type="number" name="price"
           step="0.01" min="0" required>

    <br><br>

    <label>Stock:</label>
    <input type="number" name="stock"
           min="0" required>

    <br><br>

    <button type="submit">Save Product</button>

</form>

<a href="index.php">Back to Products</a>
