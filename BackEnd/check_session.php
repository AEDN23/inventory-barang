<?php
session_start();

// Session timeout configuration
$session_timeout = 3600; // 1 jam

// Periksa apakah waktu terakhir aktivitas disimpan di sesi
if (isset($_SESSION['last_activity'])) {
    // Hitung selisih waktu antara sekarang dan waktu terakhir aktivitas
    $elapsed_time = time() - $_SESSION['last_activity'];

    // Jika selisih waktu melebihi batas, hapus sesi dan redirect ke halaman login
    if ($elapsed_time > $session_timeout) {
        session_unset(); // Hapus semua variabel sesi
        session_destroy(); // Hancurkan sesi
        header("Location: ../index.php?timeout=true");
        exit();
    }
}
// Update waktu terakhir aktivitas
$_SESSION['last_activity'] = time();

// Periksa apakah sesi id dan role ada
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: ../index.php");
    exit();
}

// Ambil data lengkap user dari database jika belum ada di session
if (!isset($_SESSION['username']) || !isset($_SESSION['nama_lengkap']) || !isset($_SESSION['departemen'])) {
    // Pastikan koneksi database tersedia
    if (isset($conn)) {
        $user_id = intval($_SESSION['id']);
        $query = "SELECT u.username, u.nama_lengkap, u.departemen, r.role_name 
                  FROM user u 
                  JOIN role r ON u.role_id = r.id 
                  WHERE u.id = $user_id";

        $result = mysqli_query($conn, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            // Simpan data user ke session
            $_SESSION['username'] = $user_data['username'];
            $_SESSION['nama_lengkap'] = $user_data['nama_lengkap'];
            $_SESSION['departemen'] = $user_data['departemen'];
            $_SESSION['role_name'] = $user_data['role_name'];
        }
    }
}

// Fungsi untuk memeriksa role tertentu
function check_role($required_role)
{
    if ($_SESSION['role'] !== $required_role) {
        header("Location: ../index.php");
        exit();
    }
}

// Fungsi untuk memeriksa multiple roles
function check_roles($allowed_roles = [])
{
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        header("Location: ../index.php");
        exit();
    }
}
