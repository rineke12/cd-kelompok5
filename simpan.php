<?php
session_start();
require "data.php";
require "keamanan.php";
wajibLogin();
if ($_SERVER["REQUEST_METHOD"] == "POST") { cekCsrf(); }
if ($_SERVER["REQUEST_METHOD"] != "POST") { header("Location: admin.php"); exit; }
$id = (int) ($_POST["id"] ?? 0);
$data = [];
foreach (["nama_pelanggan", "nomor_polisi", "jenis_motor", "keluhan", "biaya", "status"] as $kolom) {
    $data[$kolom] = trim($_POST[$kolom] ?? "");
}
$lama = $id > 0 ? $aksi->detail($id) : null;
if ($id > 0 && !$lama) { header("Location: admin.php"); exit; }
$error = $aksi->periksa($data, $lama);
if (count($error) > 0) {
    $_SESSION["error"] = $error; $_SESSION["lama"] = $data;
    header("Location: form.php?id=" . $id); exit;
}
$aksi->simpan($data, $id);
$_SESSION["pesan"] = "Data servis disimpan.";
header("Location: admin.php"); exit;
