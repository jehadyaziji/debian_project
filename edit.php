<?php

require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid product ID.');
}

$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE id = ?"
);

$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    http_response_code(404);
    exit('Product not found.');
}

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
            "UPDATE products
             SET name = ?, price = ?, stock = ?
             WHERE id = ?"
        );

        $stmt->execute([$name, $price, $stock, $id]);

        header('Location: index.php');
        exit;
    }
}

?>

<h1>Edit Product</h1>

<p><?= htmlspecialchars($error) ?></p>

<form method="POST">

    <label>Name:</label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($product['name']) ?>"
           required>

    <br><br>

    <label>Price:</label>
    <input type="number" name="price"
           value="<?= $product['price'] ?>"
           step="0.01" min="0" required>

    <br><br>

    <label>Stock:</label>
    <input type="number" name="stock"
           value="<?= $product['stock'] ?>"
           min="0" required>

    <br><br>

    <button type="submit">Update Product</button>

</form>

<a href="index.php">Back to Products</a>
