<?php
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id' => (int)$_SESSION['user_id'],
        'name' => $_SESSION['user_name'],
        'role' => $_SESSION['user_role'],
    ];
}

function redirect_to_dashboard() {
    redirect($_SESSION['user_role'] . '/dashboard.php');
}

function require_role($role) {
    if (!is_logged_in()) {
        redirect('login.php');
    }
    if ($_SESSION['user_role'] !== $role) {
        redirect_to_dashboard();
    }
}

function login_user($email, $password) {
    $email = strtolower(trim($email));
    $rows = db_select('SELECT * FROM users WHERE email = ?', 's', [$email]);
    if (count($rows) === 0 || !password_verify($password, $rows[0]['password'])) {
        return false;
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$rows[0]['id'];
    $_SESSION['user_name'] = $rows[0]['name'];
    $_SESSION['user_role'] = $rows[0]['role'];
    return true;
}

function register_user($post) {
    $hash = password_hash($post['password'], PASSWORD_DEFAULT);
    $sql = 'INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)';
    return db_execute($sql, 'sssss', [
        trim($post['name']),
        strtolower(trim($post['email'])),
        trim($post['phone'] ?? ''),
        $hash,
        $post['role'],
    ]);
}
