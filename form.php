<?php
session_start();
require "data.php";
require "keamanan.php";
wajibLogin();
$id = (int) ($_GET["id"] ?? 0);
$isi = ["nama_pelanggan"=>"", "nomor_polisi"=>"", "jenis_motor"=>"", "keluhan"=>"", "biaya"=>0, "status"=>"menunggu"];
if ($id > 0) {
    $isi = $aksi->detail($id);
    if (!$isi || $isi["status"] == "selesai") {
        unset($_SESSION["lama"], $_SESSION["error"]);
        $_SESSION["pesan"] = "Servis tidak ditemukan atau sudah selesai.";
        header("Location: admin.php"); exit;
    }
}
$isi = $_SESSION["lama"] ?? $isi;
$error = $_SESSION["error"] ?? [];
unset($_SESSION["lama"], $_SESSION["error"]);
$judul = $id > 0 ? "Ubah Servis" : "Tambah Servis";
require "views/form.php";
