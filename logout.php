<?php
// =============================================
// Pertemuan 13, Tahap 1: keluar dari admin
// =============================================
session_start();
unset($_SESSION["admin"], $_SESSION["csrf"]);
session_regenerate_id(true);
header("Location: login.php");
exit;
