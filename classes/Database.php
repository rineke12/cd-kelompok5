<?php
class Database
{
    protected $koneksi;

    public function __construct()
    {
        $config = require __DIR__ . "/../config.php";

        // di hosting, pesan error disembunyikan
        if ($config["mode"] == "hosting") {
            ini_set("display_errors", "0");
        }

        $this->koneksi = new mysqli($config["host"], $config["user"], $config["pass"], $config["nama"]);
        $this->koneksi->set_charset("utf8mb4");
    }
}
