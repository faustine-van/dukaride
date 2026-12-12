<?php
// Form checks. Each function returns an error message, or '' if all is OK.

function validate_registration($post) {
    $name = trim($post['name'] ?? '');
    $email = strtolower(trim($post['email'] ?? ''));
    $password = $post['password'] ?? '';
    $role = $post['role'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        return 'Please fill in all the fields.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        return 'Password must be at least 6 characters.';
    }
    if ($role !== 'merchant' && $role !== 'rider') {
        return 'Please choose Merchant or Rider.';
    }
    $found = db_select('SELECT id FROM users WHERE email = ?', 's', [$email]);
    if (count($found) > 0) {
        return 'That email is already registered.';
    }
    return '';
}

function validate_job_input($post) {
    $name = trim($post['customer_name'] ?? '');
    $phone = trim($post['customer_phone'] ?? '');
    $address = trim($post['address'] ?? '');
    $item = trim($post['item_description'] ?? '');
    $cod = $post['cod_amount'] ?? '';

    if ($name === '' || $phone === '' || $address === '' || $item === '') {
        return 'Please fill in all the required fields.';
    }
    if (!preg_match('/^[0-9+ ]{9,15}$/', $phone)) {
        return 'Please enter a valid customer phone number.';
    }
    if (!is_numeric($cod) || $cod < 0) {
        return 'COD amount must be 0 or more.';
    }
    return '';
}
