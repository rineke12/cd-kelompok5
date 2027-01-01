<?php
// =============================================
// Pertemuan 13: fungsi keamanan yang dipakai halaman admin
// Dipanggil setelah session_start()
// =============================================

// Tahap 1: halaman admin hanya untuk yang sudah login
function wajibLogin()
{
    if (!isset($_SESSION["admin"])) {
        header("Location: login.php");
        exit;
    }
}

// Tahap 4: token CSRF, satu token acak per session
function tokenCsrf()
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

// Tahap 4: tolak kiriman yang tidak membawa token yang sama
function cekCsrf()
{
    $kiriman = $_POST["csrf"] ?? "";
    if (!hash_equals(tokenCsrf(), $kiriman)) {
        http_response_code(403);
        exit("Permintaan ditolak: token CSRF tidak cocok.");
    }
}
