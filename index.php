<?php

require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h1>Product Management 2</h1>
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
