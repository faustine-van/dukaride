<div class="job-card">
    <div class="job-card-top">
        <strong>Job #<?= (int)$job['id'] ?></strong>
        <span class="status <?= status_class($job['status']) ?>"><?= e($job['status']) ?></span>
    </div>
    <p><b>Shop:</b> <?= e($job['merchant_name']) ?> (<?= e($job['merchant_phone']) ?>)</p>
    <p><b>Customer:</b> <?= e($job['customer_name']) ?> -
        <a href="tel:<?= e($job['customer_phone']) ?>"><?= e($job['customer_phone']) ?></a></p>
    <p><b>Address:</b> <?= e($job['address']) ?></p>
    <p><b>Item:</b> <?= e($job['item_description']) ?></p>
    <p><b>COD:</b> <?= money($job['cod_amount']) ?></p>

    <form method="post" action="<?= BASE_URL ?>/rider/job_action.php" class="job-actions">
        <input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>">
        <?php if ($mode === 'open'): ?>
            <button type="submit" name="action" value="claim" class="btn">Claim this job</button>
        <?php elseif (next_status($job['status'])): ?>
            <button type="submit" name="action" value="status" class="btn">
                Mark as <?= e(next_status($job['status'])) ?>
            </button>
        <?php elseif ($job['cod_amount'] > 0 && !$job['cod_collected']): ?>
            <button type="submit" name="action" value="cod" class="btn"
                    data-confirm="Have you collected the cash from the customer?">Mark COD collected</button>
        <?php else: ?>
            <span class="done-note">All done <?= $job['cod_amount'] > 0 ? '- COD collected' : '- no COD' ?></span>
        <?php endif; ?>
    </form>
</div>
