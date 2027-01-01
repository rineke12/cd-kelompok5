<?php
session_start();
require "data.php";
$judul = "Papan Antrean";
$daftar = $aksi->tampilkan();
require "views/publik.php";
