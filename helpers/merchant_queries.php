<?php
// Database queries for the merchant side

function get_riders() {
    return db_select("SELECT id, name FROM users WHERE role = 'rider' ORDER BY name");
}

function get_merchant_jobs($merchant_id) {
    $sql = 'SELECT j.*, r.name AS rider_name FROM jobs j
            LEFT JOIN users r ON r.id = j.rider_id
            WHERE j.merchant_id = ? ORDER BY j.id DESC';
    return db_select($sql, 'i', [$merchant_id]);
}

// Today's numbers: total deliveries, COD collected, still pending
function get_merchant_summary($merchant_id) {
    $sql = "SELECT COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN cod_collected = 1 THEN cod_amount ELSE 0 END), 0) AS cod_total,
            COALESCE(SUM(CASE WHEN status <> 'Delivered' THEN 1 ELSE 0 END), 0) AS pending
            FROM jobs WHERE merchant_id = ? AND DATE(created_at) = CURDATE()";
    $rows = db_select($sql, 'i', [$merchant_id]);
    return $rows[0];
}
