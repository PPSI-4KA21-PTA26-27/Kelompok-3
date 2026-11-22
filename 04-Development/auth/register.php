<?php include "../config/koneksi.php"; ?>

<?php
if (isset($_POST['register'])) {
    wajib_post();
    csrf_wajib();

    $nama  = trim($_POST['nama'] ?? '');
    $wa    = trim($_POST['no_wa'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $pw    = (string)($_POST['password'] ?? '');
    $err   = '';

    if ($nama === '' || panjang($nama) > 100)                                    $err = 'Nama wajib diisi (maksimal 100 karakter).';
    elseif (wa_nomor($wa) === '')                                                $err = 'Nomor WhatsApp tidak valid. Contoh: 085773022115.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) $err = 'Format email tidak valid.';
    elseif (strlen($pw) < 8)                                                     $err = 'Password minimal 8 karakter.';
    elseif (db_one($conn, "SELECT id_akun FROM akun WHERE identitas_login=?", 's', [$email])) $err = 'Email sudah terdaftar.';

    if ($err === '') {
        try {
            // 1. Insert ke tabel akun
            db_exec($conn, "INSERT INTO akun (identitas_login, kredensial, peran) VALUES (?, ?, 'pelanggan')",
                    'ss', [$email, password_hash($pw, PASSWORD_DEFAULT)]);
            $id_akun = mysqli_insert_id($conn);

            // 2. Insert ke tabel pelanggan
            db_exec($conn, "INSERT INTO pelanggan (id_akun, nama, nomor_whatsapp) VALUES (?, ?, ?)",
                    'iss', [$id_akun, $nama, wa_nomor($wa)]);

            echo "<script>alert('Register berhasil');window.location='login.php';</script>";
            exit;
        } catch (mysqli_sql_exception $ex) {
            $err = 'Error: ' . $ex->getMessage();
        }
    }
    echo "<script>alert(" . json_encode($err) . ");history.back();</script>";
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register - KRANJI AUTO TUNNING</title>
<link rel="stylesheet" href="../assets/style.css">
<link rel="icon" href="../assets/logo.png">

<style>
/* ================= VIDEO BG ================= */
.bg-video {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  z-index: -2;
  filter: brightness(0.5) blur(3px);
}

/* OVERLAY */
body::before {
  content: "";
  position: fixed;
  width: 100%;
  height: 100%;
  background: linear-gradient(to bottom, rgba(0,0,0,0.7), rgba(0,0,0,0.8));
  z-index: -1;
}

/* ================= CENTER ================= */
.auth-wrapper {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

/* ================= CARD ================= */
.auth-card {
  width: 100%;
  max-width: 400px;
  padding: 35px;
  backdrop-filter: blur(10px);
  background: rgba(20,25,35,0.65);
  border-radius: 20px;
  animation: fadeUp 0.8s ease;
}

/* ================= LOGO ================= */
.logo-center {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}
.logo-center img {
  width: 180px;
  animation: zoomLogo 1s ease;
  filter: drop-shadow(0 0 15px rgba(255,90,90,0.6));
}

/* ================= TITLE ================= */
.auth-title {
  text-align: center;
  margin-bottom: 20px;
  color: #fff;
  animation: fadeIn 1s ease;
}

/* ================= INPUT ================= */
.form-group input {
  transition: 0.3s;
}
.form-group input:focus {
  transform: scale(1.03);
  box-shadow: 0 0 12px rgba(255,90,90,0.5);
}

/* ================= BUTTON ================= */
.button { transition: 0.3s; }
.button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(255,90,90,0.5);
}

/* ================= MOBILE ================= */
@media(max-width:600px){
  .auth-card{ max-width:90%; padding:25px; }
  .logo-center img{ width:140px; }
}

/* ================= ANIMATIONS ================= */
@keyframes fadeUp {
  from { transform: translateY(40px); opacity: 0; }
  to   { transform: translateY(0);    opacity: 1; }
}
@keyframes zoomLogo {
  from { transform: scale(0.7); opacity: 0; }
  to   { transform: scale(1);   opacity: 1; }
}
@keyframes fadeIn {
  from {opacity:0;} to {opacity:1;}
}

/* ================= TOAST ================= */
.toast {
  position: fixed;
  top: 25px; right: 25px;
  background: rgba(20,25,35,0.95);
  padding: 15px 20px;
  border-radius: 12px;
  color: #fff;
  border-left: 5px solid red;
  box-shadow: 0 10px 30px rgba(0,0,0,0.4);
  transform: translateX(100px);
  opacity: 0;
  transition: 0.4s;
  z-index: 9999;
}
.toast.show { transform: translateX(0); opacity: 1; }
.toast.success { border-left: 5px solid #22c55e; }
.toast.error { border-left: 5px solid #ff5a5a; }

/* ================= LOADING ================= */
.loading {
  position: fixed; inset: 0;
  background: #000;
  display: flex; justify-content: center; align-items: center;
  z-index: 99999;
  opacity: 0; pointer-events: none;
  transition: 0.5s;
}
.loading.show { opacity: 1; pointer-events: all; }
.loader {
  width: 50px; height: 50px;
  border: 4px solid #fff;
  border-top: 4px solid #ff5a5a;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>

</head>

<body class="landing-page">
<video class="bg-video" autoplay muted loop playsinline>
  <source src="../assets/intro-video.mp4" type="video/mp4">
</video>
<div class="container" style="min-height:100vh; display:flex; align-items:center; justify-content:center;">

    <div class="card" style="max-width:420px; width:100%; padding:30px;">
      <div class="logo-center">
        <img src="../assets/logo.png" alt="Logo">
      </div>
      <h2 style="text-align:center;">Register</h2>

      <form method="POST">
        <?= csrf_field() ?>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" maxlength="100" required>
        </div>

        <div class="form-group">
            <label>No. WhatsApp</label>
            <input type="tel" name="no_wa" placeholder="085773022115" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Password (minimal 8 karakter)</label>
            <input type="password" name="password" minlength="8" required>
        </div>

        <button class="button button-primary button-full" name="register">Daftar</button>
      </form>

      <p style="text-align:center; margin-top:15px;">
        Sudah punya akun? <a href="login.php" style="color:var(--accent);">Login</a>
      </p>
    </div>

</div>
</body>
</html>