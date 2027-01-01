<?php
// =============================================
// Pertemuan 13, Tahap 1: class Admin untuk login
// Semua query sudah memakai prepared statement
// =============================================
class Admin extends Database
{
    // dipakai sekali oleh buat_admin.php
    public function tambah($username, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->koneksi->prepare(
            "INSERT INTO admin (username, password) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $username, $hash);
        return $stmt->execute();
    }

    // mengembalikan data admin kalau cocok, null kalau tidak
    public function login($username, $password)
    {
        $stmt = $this->koneksi->prepare(
            "SELECT id, username, password FROM admin WHERE username = ?"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin !== null && password_verify($password, $admin["password"])) {
            return $admin;
        }
        return null;
    }
}
