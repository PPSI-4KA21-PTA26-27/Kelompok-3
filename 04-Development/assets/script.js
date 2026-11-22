/**
 * Script Utama KRANJI AUTO TUNNING
 * File ini menangani interaksi antarmuka pengguna (UI) seperti animasi transisi,
 * menu navigasi mobile, dan dropdown profil user. 
 * Semua kode AJAX/booking lama telah dihapus karena form menggunakan PHP Native.
 */

// ==========================================
// 1. ANIMASI SPLASH SCREEN (INTRO)
// ==========================================
const introScreen = document.getElementById("intro-screen");
const introVideo = document.getElementById("intro-video");
const enterSiteButton = document.getElementById("enter-site");

if (introScreen && enterSiteButton) {
  enterSiteButton.addEventListener("click", (event) => {
    const targetUrl = enterSiteButton.getAttribute("href");
    if (!targetUrl) return;

    // Mencegah link langsung pindah halaman agar animasi CSS bisa berjalan
    event.preventDefault();
    introScreen.classList.add("is-exiting");

    // Hentikan video agar tidak memakan memori saat transisi
    if (introVideo) {
      window.setTimeout(() => introVideo.pause(), 120);
    }

    // Tunggu 480ms (sesuai durasi animasi CSS), baru pindah halaman
    window.setTimeout(() => {
      window.location.href = targetUrl;
    }, 480);
  });
}

// ==========================================
// 2. NAVIGASI MOBILE (TOGGLE MENU)
// ==========================================
const navToggle = document.getElementById("nav-toggle");
const navLinks = document.querySelectorAll(".site-nav a");

// Menutup menu mobile otomatis ketika salah satu link diklik
navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    if (navToggle) navToggle.checked = false;
  });
});

// ==========================================
// 3. DROPDOWN PROFIL USER (POJOK KANAN ATAS)
// ==========================================
document.querySelectorAll('.user-btn').forEach(btn => {
  btn.addEventListener('click', function () {
    // Toggle class 'active' pada parent container untuk memunculkan menu
    this.parentElement.classList.toggle('active');
  });
});

// Menutup dropdown otomatis jika user mengklik area di luar dropdown
document.addEventListener('click', function(e){
  document.querySelectorAll('.user-dropdown').forEach(drop => {
    if(!drop.contains(e.target)){
      drop.classList.remove('active');
    }
  });
});