<?php
session_start();
require "data.php";
$judul = "Login Admin";
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $akun = new Admin();
    $admin = $akun->login($username, $password);

    if ($admin !== null) {
        session_regenerate_id(true);
        $_SESSION["admin"] = $admin["username"];
        header("Location: admin.php");
        exit;
    }
    $pesan = "Username atau password salah.";
}
require "views/login.php";
