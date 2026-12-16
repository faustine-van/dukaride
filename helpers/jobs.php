<?php

function next_status($status) {
    $steps = [
        'Pending' => 'Picked Up',
        'Picked Up' => 'On the Way',
        'On the Way' => 'Delivered',
    ];
    return $steps[$status] ?? null;
}

function resolve_rider_id($value) {
    if ($value === '') {
        return null;
    }
    $sql = "SELECT id FROM users WHERE id = ? AND role = 'rider'";
    $rows = db_select($sql, 'i', [(int)$value]);
    return count($rows) > 0 ? (int)$rows[0]['id'] : false;
}

function create_job($merchant_id, $rider_id, $post) {
    $sql = 'INSERT INTO jobs (merchant_id, rider_id, customer_name, customer_phone,
            address, item_description, cod_amount) VALUES (?, ?, ?, ?, ?, ?, ?)';
    return db_execute($sql, 'iissssd', [
        $merchant_id,
        $rider_id,
        trim($post['customer_name']),
        trim($post['customer_phone']),
        trim($post['address']),
        trim($post['item_description']),
        (float)$post['cod_amount'],
    ]);
}

function process_job_form($merchant_id, $post) {
    $error = validate_job_input($post);
    if ($error !== '') {
        return $error;
    }
    $rider_id = resolve_rider_id($post['rider_id'] ?? '');
    if ($rider_id === false) {
        return 'That rider could not be found.';
    }
    create_job($merchant_id, $rider_id, $post);
    return '';
}
