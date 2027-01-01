<?php
require_once "classes/Database.php";
require_once "classes/Servis.php";
require_once "classes/Aksi.php";
require_once "classes/Admin.php";
$aksi = new Aksi();
function rupiah($angka) { return "Rp" . number_format($angka, 0, ",", "."); }
function teks($nilai) { return htmlspecialchars($nilai, ENT_QUOTES, "UTF-8"); }
