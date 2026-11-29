<?php
require 'db.php';

$search = trim($_GET['search'] ?? '');

$stmt = $pdo->prepare(
    "SELECT * FROM products WHERE name LIKE :search"
);

$stmt->execute([
    'search' => '%' . $search . '%'
]);

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Product Management 2</h1>
<form method="GET" action="index.php">
    <input type="text"
       name="search"
       placeholder="Search products..."
       value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Search</button>
</form>
<a href="create.php">Add Product</a>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product['id'] ?></td>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td><?= $product['price'] ?> €</td>
            <td><?= $product['stock'] ?></td>
            <td>

    <form method="POST" action="delete.php"
          style="display:inline"
          onsubmit="return confirm('Delete this product?');">

        <input type="hidden" name="id"
               value="<?= $product['id'] ?>">

        <button type="submit">Delete</button>
    </form>
</td>
        </tr>
    <?php endforeach; ?>
</table>
