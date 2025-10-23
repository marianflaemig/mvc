<h1><?= htmlspecialchars($page_title) ?></h1>
    <div class="form-container">

        <form method="POST" action="<?= BASE_PATH ?>/products/update">
 
            <input type="text" id="product_id" name="product_id" value ="<?= htmlspecialchars($id) ?>" hidden>

            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" value ="<?= htmlspecialchars($name) ?>" required>

            <label for="product_price">Price:</label>
            <input type="number" id="product_price" name="product_price" value ="<?= htmlspecialchars($price) ?>" step="0.01" min="0.01" required>

            <button class="sav-link" type="submit">Save Product</button>
            <a class="can-link" href="<?= BASE_PATH ?>/products" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>