<?php include "../config/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - KRANJI AUTO TUNING</title>

<link rel="icon" href="../assets/logo.png">
<link rel="stylesheet" href="../assets/style.css">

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
.button {
  transition: 0.3s;
}

.button:hover {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(255,90,90,0.5);
}

/* ================= MOBILE ================= */
@media(max-width:600px){
  .auth-card{
    max-width:90%;
    padding:25px;
  }

  .logo-center img{
    width:140px;
  }
}

/* ================= ANIMATIONS ================= */
@keyframes fadeUp {
  from {
    transform: translateY(40px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

@keyframes zoomLogo {
  from {
    transform: scale(0.7);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}

@keyframes fadeIn {
  from {opacity:0;}
  to {opacity:1;}
}

/* ================= TOAST ================= */
.toast {
  position: fixed;
  top: 25px;
  right: 25px;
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

.toast.show {
  transform: translateX(0);
  opacity: 1;
}

.toast.success {
  border-left: 5px solid #22c55e;
}

.toast.error {
  border-left: 5px solid #ff5a5a;
}

/* ================= LOADING ================= */
.loading {
  position: fixed;
  inset: 0;
  background: #000;
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 99999;
  opacity: 0;
  pointer-events: none;
  transition: 0.5s;
}

.loading.show {
  opacity: 1;
  pointer-events: all;
}

.loader {
  width: 50px;
  height: 50px;
  border: 4px solid #fff;
  border-top: 4px solid #ff5a5a;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

</style>
</head>

<body class="landing-page">

<!-- VIDEO -->
<video class="bg-video" autoplay muted loop playsinline>
  <source src="../assets/intro-video.mp4" type="video/mp4">
</video>

<!-- LOADING -->
<div class="loading" id="loading">
  <div class="loader"></div>
</div>

<div class="auth-wrapper">
  <div class="card auth-card">

    <div class="logo-center">
      <img src="../assets/logo.png">
    </div>

    <h2 class="auth-title">Login</h2>

    <form action="proses_login.php" method="POST" id="loginForm">
        <?= csrf_field() ?>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" required>
      </div>

      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <button class="button button-primary button-full">
        Login
      </button>

    </form>

    <p style="text-align:center; margin-top:15px;">
      Belum punya akun?
      <a href="register.php" style="color:var(--accent);">Daftar</a>
    </p>

  </div>
</div>

<!-- TOAST -->
<?php if(isset($_SESSION['error'])): ?>
<div class="toast error" id="toast">
  <?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); endif; ?>

<?php if(isset($_SESSION['success'])): ?>
<div class="toast success" id="toast">
  <?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); endif; ?>

<script>

// TOAST
const toast = document.getElementById("toast");
if(toast){
  setTimeout(()=> toast.classList.add("show"),100);
  setTimeout(()=> toast.classList.remove("show"),3000);
}

// LOADING SAAT SUBMIT
const form = document.getElementById("loginForm");
const loading = document.getElementById("loading");

form.addEventListener("submit", () => {
  loading.classList.add("show");
});

// REDIRECT SMOOTH
<?php if(isset($_SESSION['redirect'])): ?>
setTimeout(()=>{
  document.getElementById("loading").classList.add("show");

  setTimeout(()=>{
    window.location.href = "<?= $_SESSION['redirect']; ?>";
  },1000);

},1500);
<?php unset($_SESSION['redirect']); endif; ?>

</script>

</body>
</html>