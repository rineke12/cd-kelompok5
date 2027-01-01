<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= teks($judul) ?> | Bengkel Motor Pak Darto</title><link rel="stylesheet" href="css/style.css"></head><body>
<header><strong>Bengkel Motor Pak Darto</strong><button id="menu" type="button">Menu</button>
<nav id="nav"><a href="index.php">Papan Antrean</a><a href="tentang.php">Tentang</a><a href="admin.php">Kelola Servis</a><?php if (isset($_SESSION["admin"])) { ?><a href="logout.php">Keluar</a><?php } ?></nav></header>
<main>
