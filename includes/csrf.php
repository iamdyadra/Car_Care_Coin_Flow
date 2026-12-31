<?php
// Token supaya form admin hanya bisa dikirim dari halaman aplikasi ini.

function csrfToken() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField() {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}

function cekCsrf() {
    $kiriman = $_POST['csrf'] ?? '';
    if (!is_string($kiriman) || !hash_equals(csrfToken(), $kiriman)) {
        http_response_code(403);
        exit('Sesi form sudah habis. Muat ulang halaman lalu coba lagi.');
    }
}
