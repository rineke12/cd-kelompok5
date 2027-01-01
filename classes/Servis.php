<?php
class Servis
{
    private $data;
    public function __construct($data) { $this->data = $data; }
    public function getData() { return $this->data; }
    // "BH 1234 XY" menjadi "BH 1*** XY"
    public function nomorPublik()
    {
        $nomor = trim($this->data["nomor_polisi"]);
        $depan = "";
        $angka = "";
        $belakang = "";
        $spasi = 0;

        // baca nomor polisi huruf demi huruf
        for ($i = 0; $i < strlen($nomor); $i++) {
            $huruf = $nomor[$i];
            if ($huruf == " ") {
                $spasi = $spasi + 1;
            } elseif ($spasi == 0) {
                $depan = $depan . $huruf;
            } elseif ($spasi == 1 && $angka == "") {
                $angka = $huruf; // hanya angka pertama
            } elseif ($spasi == 2) {
                $belakang = $belakang . $huruf;
            }
        }

        // format tidak sesuai: sembunyikan semuanya
        if ($spasi != 2 || strlen($depan) > 2) {
            return "****";
        }
        return $depan . " " . $angka . "*** " . $belakang;
    }
    public function bolehDiubah() { return $this->data["status"] != "selesai"; }
}
