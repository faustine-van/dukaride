<?php
// Small helper functions used on many pages

// Make text safe to print inside HTML
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Print an old form value (so the form keeps what the user typed)
function old($data, $key) {
    return e($data[$key] ?? '');
}

function redirect($path) {
    header('Location: ' . BASE_URL . '/' . $path);
    exit;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function show_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
    }
}

function money($amount) {
    return CURRENCY . ' ' . number_format((float)$amount);
}

// "Picked Up" becomes "status-picked-up" (used as a CSS class)
function status_class($status) {
    return 'status-' . strtolower(str_replace(' ', '-', $status));
}
