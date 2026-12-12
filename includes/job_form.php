<div class="form-card form-wide">
    <h1>New delivery job</h1>
    <p class="form-sub">Fill in the details and pick a rider, or leave it open for any rider.</p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <label for="customer_name">Customer name</label>
        <input type="text" id="customer_name" name="customer_name" value="<?= old($old, 'customer_name') ?>" required>

        <label for="customer_phone">Customer phone</label>
        <input type="text" id="customer_phone" name="customer_phone" value="<?= old($old, 'customer_phone') ?>" required>

        <label for="address">Delivery address</label>
        <input type="text" id="address" name="address" placeholder="e.g. KG 11 Ave, near the market" value="<?= old($old, 'address') ?>" required>

        <label for="item_description">Item description</label>
        <textarea id="item_description" name="item_description" rows="3" required><?= old($old, 'item_description') ?></textarea>

        <label for="cod_amount">Cash on Delivery amount (<?= CURRENCY ?>)</label>
        <input type="number" id="cod_amount" name="cod_amount" min="0" step="any" value="<?= old($old, 'cod_amount') ?: '0' ?>" required>

        <label for="rider_id">Assign rider</label>
        <select id="rider_id" name="rider_id">
            <option value="">Any available rider</option>
            <?php foreach ($riders as $rider): ?>
                <option value="<?= (int)$rider['id'] ?>" <?= (string)($old['rider_id'] ?? '') === (string)$rider['id'] ? 'selected' : '' ?>>
                    <?= e($rider['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn">Post delivery</button>
        <a class="btn btn-light" href="<?= BASE_URL ?>/merchant/dashboard.php">Cancel</a>
    </form>
</div>
