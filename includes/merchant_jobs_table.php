<?php if (count($jobs) === 0): ?>
    <p class="empty-note">No deliveries yet. Create your first one!</p>
<?php else: ?>
<div class="table-wrap">
    <table class="job-table">
        <thead>
            <tr>
                <th>#</th><th>Customer</th><th>Address</th><th>Item</th>
                <th>COD</th><th>Rider</th><th>Status</th><th>COD paid</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($jobs as $job): ?>
            <tr>
                <td><?= (int)$job['id'] ?></td>
                <td><?= e($job['customer_name']) ?><br><small><?= e($job['customer_phone']) ?></small></td>
                <td><?= e($job['address']) ?></td>
                <td><?= e($job['item_description']) ?></td>
                <td><?= money($job['cod_amount']) ?></td>
                <td><?= $job['rider_name'] ? e($job['rider_name']) : 'Any available rider' ?></td>
                <td><span class="status <?= status_class($job['status']) ?>"><?= e($job['status']) ?></span></td>
                <td><?= $job['cod_collected'] ? 'Yes' : 'No' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>
