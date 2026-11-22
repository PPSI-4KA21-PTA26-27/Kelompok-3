<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
      name="description"
      content="Halaman pembuka KRANJI AUTO TUNNING menuju website bengkel mobil dan jasa mekanik."
    >
    <meta name="theme-color" content="#0d1016">
    <title>KRANJI AUTO TUNNING | Masuk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    >
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="assets/style.css">
  </head>
  <body class="intro-page">
    <main class="intro-screen" id="intro-screen" aria-label="Halaman pembuka KRANJI AUTO TUNNING">
      <!-- Agar lebih ringan, file video pembuka sebaiknya dikompres ke MP4 H.264 720p/1080p dengan bitrate yang efisien. -->
      <video
        class="intro-video"
        id="intro-video"
        autoplay
        muted
        loop
        playsinline
        preload="metadata"
        poster="assets/galeri-2.jpg"
      >
        <source src="assets/intro-video.mp4" type="video/mp4">
        Browser Anda belum mendukung pemutaran video pembuka.
      </video>

      <div class="intro-overlay" aria-hidden="true"></div>

      <div class="intro-panel">
        <img
          src="assets/logo.png"
          alt="Logo KRANJI AUTO TUNNING"
          class="intro-logo"
          decoding="async"
          fetchpriority="high"
        >
        <p class="intro-kicker">Bengkel Mobil & Jasa Mekanik Profesional</p>
        <h1 class="intro-title">Selamat Datang di KRANJI AUTO TUNNING</h1>
        <p class="intro-description">
          Service kendaraan, perawatan, konsultasi mekanik, dan booking WhatsApp yang praktis dalam nuansa bengkel
          otomotif yang modern.
        </p>
        <a href="home.php" class="button button-primary intro-enter" id="enter-site">Masuk ke Web Bengkel</a>
      </div>
    </main>

    <script src="assets/script.js"></script>
  </body>
</html>


