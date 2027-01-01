<?php
session_start();
$judul = "Tentang";
function teks($nilai) { return htmlspecialchars($nilai, ENT_QUOTES, "UTF-8"); }
require "views/tentang.php";
