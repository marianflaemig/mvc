    <h1><?= htmlspecialchars($page_title) ?></h1>

    <!-- Display the success/error message if it exists -->
    <?php \App\core\FlashMessage::display(); ?>

    <!-- Link to the new form (GET request) -->
    <a href="<?= BASE_PATH ?>/products/new" class="add-link">Add New Product</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>$<?= htmlspecialchars(number_format($product['price'], 2)) ?></td>
                        <td>
                            <form method="POST" action="<?= BASE_PATH ?>/products/updateForm" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                                <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['name']) ?>">
                                <input type="hidden" name="product_price" value="<?= htmlspecialchars($product['price']) ?>">
                                <button type="submit" class="upd-link">
                                    Update Product
                                </button>
                            </form>
                            <form method="POST" action="<?= BASE_PATH ?>/products/delete" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                                <button type="submit" class="del-link" onclick="return confirm('Are you sure you want to delete this product?');">
                                    Delete Product
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No products found. Add one above!</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>