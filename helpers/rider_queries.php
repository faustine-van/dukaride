<?php
// Database queries for the rider side

const RIDER_JOB_SELECT = 'SELECT j.*, m.name AS merchant_name, m.phone AS merchant_phone
                          FROM jobs j JOIN users m ON m.id = j.merchant_id';

function get_rider_jobs($rider_id) {
    $sql = RIDER_JOB_SELECT . ' WHERE j.rider_id = ?
           ORDER BY (j.status = "Delivered"), j.id DESC';
    return db_select($sql, 'i', [$rider_id]);
}

function get_open_jobs() {
    return db_select(RIDER_JOB_SELECT . ' WHERE j.rider_id IS NULL ORDER BY j.id DESC');
}

// Only works if nobody else has taken the job yet
function claim_job($job_id, $rider_id) {
    $sql = 'UPDATE jobs SET rider_id = ? WHERE id = ? AND rider_id IS NULL';
    return db_execute($sql, 'ii', [$rider_id, $job_id]) > 0;
}

// Moves the job one step forward: Pending -> Picked Up -> On the Way -> Delivered
function update_job_status($job_id, $rider_id) {
    $rows = db_select('SELECT status FROM jobs WHERE id = ? AND rider_id = ?', 'ii', [$job_id, $rider_id]);
    if (count($rows) === 0 || next_status($rows[0]['status']) === null) {
        return false;
    }
    $sql = 'UPDATE jobs SET status = ? WHERE id = ? AND rider_id = ? AND status = ?';
    $params = [next_status($rows[0]['status']), $job_id, $rider_id, $rows[0]['status']];
    return db_execute($sql, 'siis', $params) > 0;
}

function mark_cod_collected($job_id, $rider_id) {
    $sql = "UPDATE jobs SET cod_collected = 1 WHERE id = ? AND rider_id = ? AND status = 'Delivered'";
    return db_execute($sql, 'ii', [$job_id, $rider_id]) > 0;
}

function get_rider_summary($rider_id) {
    $sql = "SELECT COUNT(*) AS done,
            COALESCE(SUM(CASE WHEN cod_collected = 1 THEN cod_amount ELSE 0 END), 0) AS collected,
            COALESCE(SUM(CASE WHEN cod_collected = 0 THEN cod_amount ELSE 0 END), 0) AS waiting
            FROM jobs WHERE rider_id = ? AND status = 'Delivered'";
    $rows = db_select($sql, 'i', [$rider_id]);
    return $rows[0];
}
