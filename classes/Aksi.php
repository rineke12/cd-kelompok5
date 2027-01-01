<?php
class Aksi extends Database
{
    public function tampilkan()
    {
        return $this->koneksi->query("SELECT * FROM servis ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
    }
    public function detail($id)
    {
        $stmt = $this->koneksi->prepare("SELECT * FROM servis WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    public function periksa($data, $lama = null)
    {
        $error = [];
        $urutan = ["menunggu", "dikerjakan", "selesai"];
        foreach (["nama_pelanggan", "nomor_polisi", "jenis_motor", "keluhan"] as $kolom) {
            if (trim($data[$kolom]) == "") { $error[] = "Semua data pelanggan dan servis wajib diisi."; break; }
        }
        if (strlen($data["nama_pelanggan"]) > 100) { $error[] = "Nama paling panjang 100 huruf."; }
        if (strlen($data["nomor_polisi"]) > 20) { $error[] = "Nomor polisi paling panjang 20 huruf."; }
        if (strlen($data["jenis_motor"]) > 80) { $error[] = "Jenis motor paling panjang 80 huruf."; }
        if (!ctype_digit($data["biaya"]) || $data["biaya"] > 2147483647) {
            $error[] = "Biaya harus berupa rupiah bulat antara 0 dan 2147483647.";
        }
        if (!in_array($data["status"], $urutan)) { $error[] = "Status tidak dikenal."; }
        if ($data["status"] == "selesai" && $data["biaya"] <= 0) { $error[] = "Status selesai memerlukan biaya lebih dari nol."; }
        if ($lama !== null) {
            if ($lama["status"] == "selesai") { $error[] = "Servis selesai tidak dapat diubah."; }
            $boleh = false;
            if ($data["status"] == $lama["status"]) { $boleh = true; }
            if ($lama["status"] == "menunggu" && $data["status"] == "dikerjakan") { $boleh = true; }
            if ($lama["status"] == "dikerjakan" && $data["status"] == "selesai") { $boleh = true; }
            if (!$boleh) { $error[] = "Status harus maju berurutan."; }
        } elseif ($data["status"] != "menunggu") { $error[] = "Servis baru harus berstatus menunggu."; }
        return $error;
    }
    public function simpan($data, $id = 0)
    {
        $nama = $data["nama_pelanggan"]; $nomor = $data["nomor_polisi"];
        $motor = $data["jenis_motor"]; $keluhan = $data["keluhan"];
        $biaya = (int) $data["biaya"]; $status = $data["status"];
        if ($id > 0) {
            $stmt = $this->koneksi->prepare("UPDATE servis SET nama_pelanggan=?, nomor_polisi=?, jenis_motor=?, keluhan=?, biaya=?, status=? WHERE id=? AND status <> 'selesai'");
            $stmt->bind_param("ssssisi", $nama, $nomor, $motor, $keluhan, $biaya, $status, $id);
        } else {
            $stmt = $this->koneksi->prepare("INSERT INTO servis (nama_pelanggan, nomor_polisi, jenis_motor, keluhan, biaya, status) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param("ssssis", $nama, $nomor, $motor, $keluhan, $biaya, $status);
        }
        return $stmt->execute();
    }
    public function hapus($id)
    {
        $stmt = $this->koneksi->prepare("DELETE FROM servis WHERE id=? AND status <> 'selesai'");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function ringkasan()
    {
        $menunggu = $this->koneksi->query("SELECT COUNT(*) AS jumlah FROM servis WHERE status = 'menunggu'")->fetch_assoc();
        $dikerjakan = $this->koneksi->query("SELECT COUNT(*) AS jumlah FROM servis WHERE status = 'dikerjakan'")->fetch_assoc();
        $selesai = $this->koneksi->query("SELECT COALESCE(SUM(biaya), 0) AS total FROM servis WHERE status = 'selesai'")->fetch_assoc();

        return [
            "menunggu" => $menunggu["jumlah"],
            "dikerjakan" => $dikerjakan["jumlah"],
            "total" => $selesai["total"]
        ];
    }
}
