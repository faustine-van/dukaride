<?php
require_once __DIR__ . '/../helpers/bootstrap.php';
require_role('merchant');

$user = current_user();
$riders = get_riders();
$error = '';
$old = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST;
    $error = process_job_form($user['id'], $_POST);
    if ($error === '') {
        set_flash('success', 'Delivery job posted.');
        redirect('merchant/dashboard.php');
    }
}

$page_title = 'New Delivery';
require_once __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/job_form.php';
require_once __DIR__ . '/../includes/footer.php';
