<?php
include "../config/koneksi.php";
wajib_post();
csrf_wajib();

$email    = strtolower(trim($_POST['email'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if(login_terblokir($conn, $email)){
    $_SESSION['error'] = "Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.";
    header("Location: login.php"); exit;
}

// JOIN tabel akun dan pelanggan
$user = db_one($conn, "SELECT a.id_akun, a.kredensial, a.peran, p.nama 
                       FROM akun a 
                       LEFT JOIN pelanggan p ON a.id_akun = p.id_akun 
                       WHERE a.identitas_login = ? LIMIT 1", 's', [$email]);

// Selalu jalankan password_verify (hash tiruan jika email tidak ada) agar waktu respons sama.
$hash = $user['kredensial'] ?? '$2y$10$3aR3Evt851wUA1/2Tt9y5eWj9gaXFcLLGowq7j43Fi5A/PU/b0RjC';

if($user && password_verify($password, $hash)){
    login_bersih($conn, $email);
    $tujuan = $_SESSION['setelah_login'] ?? 'home.php';
    session_regenerate_id(true);

    // Simpan session sesuai skema baru
    $_SESSION['user'] = [
        'id'   => (int)$user['id_akun'],
        'nama' => $user['nama'] ?? 'Admin',   // Admin tidak punya baris di tabel pelanggan
        'role' => $user['peran']              // 'pelanggan' / 'admin' / 'owner'
    ];
    unset($_SESSION['csrf'], $_SESSION['setelah_login']);

    $_SESSION['success']  = "Login berhasil!";
    $_SESSION['redirect'] = ($user['peran'] === 'admin') ? "../admin/index.php"
                          : (($user['peran'] === 'owner') ? "../admin/rekap.php" : "../".$tujuan);
} else {
    login_gagal($conn, $email);
    $_SESSION['error'] = "Email atau Password salah!";
}

header("Location: login.php");
exit;
