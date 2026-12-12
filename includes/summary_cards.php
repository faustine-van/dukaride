<div class="summary-grid">
    <?php foreach ($cards as $card): ?>
        <div class="summary-card">
            <p class="summary-label"><?= e($card[0]) ?></p>
            <p class="summary-value"><?= e($card[1]) ?></p>
        </div>
    <?php endforeach; ?>
</div>
