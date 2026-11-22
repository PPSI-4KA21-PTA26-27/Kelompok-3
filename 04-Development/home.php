<?php
include "config/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta
      name="description"
      content="Landing page KRANJI AUTO TUNNING untuk layanan bengkel mobil, jasa mekanik, service kendaraan, dan booking online via WhatsApp."
    >
    <meta name="theme-color" content="#0d1016">
    <title>KRANJI AUTO TUNNING | Bengkel Mobil & Jasa Mekanik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
      href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    >
    <link rel="icon" type="image/png" href="assets/logo.png">
    <link rel="stylesheet" href="assets/style.css">
  </head>


<!-- ================= HEADER ================= -->
<body class="landing-page">
    <div class="site-shell">
      <header class="site-header">
        <div class="container nav-row">
          <a class="brand" href="#home" aria-label="Beranda KRANJI AUTO TUNNING">
            <img
              src="assets/logo.png"
              alt="Logo KRANJI AUTO TUNNING"
              class="brand-logo"
              decoding="async"
              fetchpriority="high"
            >
          </a>

          <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Buka menu navigasi">
          <label for="nav-toggle" class="nav-toggle-button" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </label>

    <nav class="site-nav">
      <a href="#home">Home</a>
      <a href="#layanan">Layanan</a>
      <a href="#tentang">Tentang Kami</a>
      <a href="#galeri">Galeri</a>
      <a href="#booking">Booking</a>
      <a href="#kontak">Kontak</a>

      <!-- LOGIN SYSTEM -->
      <?php if(isset($_SESSION['user'])): ?>
   <div class="user-dropdown">
  <button class="user-btn">
  👤 <?= e($_SESSION['user']['nama']); ?>
</button>

  <div class="user-menu">

    <?php if($_SESSION['user']['role'] == 'admin'): ?>
      <!-- KHUSUS ADMIN -->
      <a href="admin/index.php">Dashboard Admin</a>
    <?php else: ?>
      <!-- KHUSUS USER -->
      <a href="riwayat.php">Riwayat Booking</a>
    <?php endif; ?>

    <a href="auth/logout.php">Logout</a>

  </div>
</div>
<?php else: ?>
  <a href="auth/login.php">Login</a>
  <a href="auth/register.php">Register</a>
<?php endif; ?>

      <a href="booking.php" class="button button-primary nav-cta">
        Booking Sekarang
      </a>
    </nav>

  </div>
</header>

<!-- ================= HERO ================= -->
<section class="hero section" id="home">
          <div class="container hero-grid">
            <div class="hero-copy">
              <p class="eyebrow">Bengkel Mobil Profesional</p>
              <h1>Solusi Bengkel Mobil Profesional</h1>
              <p class="hero-text">
                Layanan perawatan dan perbaikan kendaraan dengan tenaga mekanik berpengalaman, pengerjaan rapi, dan
                proses yang cepat langsung terhubung ke WhatsApp.
              </p>

              <div class="hero-actions">
                <a href="booking.php" class="button button-primary">Booking Sekarang</a>
                <a href="#galeri" class="button button-secondary">Lihat Galeri</a>
              </div>

              <ul class="hero-list">
                <li>Pelayanan komunikatif dan konsultasi jujur</li>
                <li>Service kendaraan harian hingga perbaikan mesin</li>
                <li>Bengkel aktif dengan penanganan yang rapi</li>
              </ul>
            </div>

            <div class="hero-media card">
              <div class="hero-media-top">
                <img
                  src="assets/logo.png"
                  alt="Logo KRANJI AUTO TUNNING"
                  class="hero-logo"
                  decoding="async"
                >
                <p>Bengkel mobil dengan nuansa sporty, clean, profesional, dan fokus pada jasa mekanik terpercaya.</p>
              </div>
              <div class="hero-media-grid">
                <div class="hero-video-wrap">
                  <!-- Video kegiatan bengkel sebaiknya tetap dikompres agar autoplay ringan di desktop dan mobile. -->
                  <video
                    class="hero-video"
                    autoplay
                    muted
                    loop
                    playsinline
                    preload="metadata"
                    poster="assets/galeri-1.jpg"
                  >
                    <source src="assets/showcase-1.mp4" type="video/mp4">
                    Browser Anda belum mendukung pemutaran video.
                  </video>
                  <span class="hero-media-badge">Aktivitas bengkel setiap hari</span>
                </div>
                <div class="hero-image-wrap">
                  <img
                    src="assets/galeri-2.jpg"
                    alt="Suasana depan KRANJI AUTO TUNNING"
                    class="hero-image"
                    decoding="async"
                    fetchpriority="high"
                  >
                </div>
              </div>
            </div>
          </div>
        </section>

<!-- ================= KEUNGGULAN ================= -->
 <section class="section deferred-section">
          <div class="container">
            <div class="section-heading centered">
              <p class="eyebrow">Keunggulan Kami</p>
              <h2>Pengalaman bengkel yang rapi, nyaman, dan meyakinkan</h2>
              <p>
                KRANJI AUTO TUNNING hadir untuk customer yang ingin bengkel aktif dengan komunikasi yang jelas dan hasil
                pengerjaan yang tertata.
              </p>
            </div>

            <div class="grid grid-4">
              <article class="card feature-card">
                <h3>Pelayanan Cepat</h3>
                <p>Proses konsultasi dan pengecekan dibuat efisien agar customer cepat mendapat arahan yang tepat.</p>
              </article>
              <article class="card feature-card">
                <h3>Mekanik Berpengalaman</h3>
                <p>Setiap kendaraan ditangani dengan perhatian pada detail, kerapian kerja, dan hasil akhir yang baik.</p>
              </article>
              <article class="card feature-card">
                <h3>Booking Mudah</h3>
                <p>Customer bisa melihat slot yang tersedia, memilih jadwal, lalu konfirmasi ke admin melalui WhatsApp.</p>
              </article>
              <article class="card feature-card">
                <h3>Bengkel Profesional</h3>
                <p>Area kerja yang tertata dan aktif memberi rasa percaya untuk service kendaraan secara nyaman.</p>
              </article>
            </div>
          </div>
        </section>

        <section class="section deferred-section" id="layanan">
          <div class="container">
            <div class="section-heading">
              <p class="eyebrow">Layanan Utama</p>
              <h2>Layanan lengkap untuk kebutuhan service kendaraan harian dan perbaikan mobil</h2>
              <p>
                Kami menyiapkan layanan bengkel mobil yang praktis dan komunikatif agar customer mudah memilih solusi
                yang sesuai dengan kondisi kendaraan.
              </p>
            </div>

            <div class="grid grid-3">
              <article class="card service-card">
                <span class="card-index">01</span>
                <h3>Service Ringan</h3>
                <p>Perawatan dasar untuk menjaga kendaraan tetap nyaman digunakan setiap hari.</p>
              </article>
              <article class="card service-card">
                <span class="card-index">02</span>
                <h3>Cek Kendaraan</h3>
                <p>Pemeriksaan kondisi kendaraan sebelum dipakai harian atau sebelum dilakukan pengerjaan lebih lanjut.</p>
              </article>
              <article class="card service-card">
                <span class="card-index">03</span>
                <h3>Service Kendaraan</h3>
                <p>Penanganan kendaraan untuk menjaga performa tetap stabil, nyaman, dan siap digunakan setiap hari.</p>
              </article>
              <article class="card service-card">
                <span class="card-index">04</span>
                <h3>Perbaikan Mesin</h3>
                <p>Pemeriksaan dan penanganan komponen mesin agar kendaraan kembali bekerja dengan optimal.</p>
              </article>
              <article class="card service-card">
                <span class="card-index">05</span>
                <h3>Konsultasi Kendaraan</h3>
                <p>Diskusi kebutuhan, estimasi pengerjaan, dan rekomendasi penanganan secara jujur dan mudah dipahami.</p>
              </article>
              <article class="card service-card">
                <span class="card-index">06</span>
                <h3>Perawatan Harian</h3>
                <p>Perawatan rutin untuk menjaga kendaraan tetap siap pakai dengan penanganan yang konsisten.</p>
              </article>
            </div>
          </div>
        </section>


<!-- ================= TENTANG ================= -->
<section class="section deferred-section" id="tentang">
          <div class="container about-grid">
            <div class="about-copy">
              <p class="eyebrow">Tentang Kami</p>
              <h2>Bengkel yang fokus pada kualitas kerja, kenyamanan customer, dan hasil yang maksimal</h2>
              <p>
                KRANJI AUTO TUNNING adalah bengkel mobil yang berfokus pada pelayanan mekanik, perawatan, dan perbaikan
                kendaraan dengan standar profesional. Kami melayani berbagai kebutuhan kendaraan mulai dari service
                ringan hingga perbaikan dengan tenaga mekanik berpengalaman.
              </p>
              <p>
                Kami percaya pelayanan yang baik bukan hanya soal memperbaiki kendaraan, tetapi juga membangun rasa
                percaya customer melalui penjelasan yang sederhana, pengerjaan yang rapi, dan proses service yang jelas
                dari awal sampai selesai.
              </p>

              <div class="card about-note">
                <h3>Visi & Komitmen Pelayanan</h3>
                <p>
                  Menjadi bengkel pilihan customer yang mencari layanan otomotif yang rapi, terpercaya, dan nyaman,
                  dengan komunikasi yang jelas dari awal hingga akhir.
                </p>
              </div>
            </div>

            <div class="about-media">
              <div class="about-photo-grid">
                <figure class="card media-photo">
                  <img
                    src="assets/galeri-1.jpg"
                    alt="Aktivitas pengerjaan mobil di KRANJI AUTO TUNNING"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <figure class="card media-photo">
                  <img
                    src="assets/galeri-3.jpg"
                    alt="Suasana bengkel KRANJI AUTO TUNNING"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
              </div>
              <div class="card about-list">
                <h3>Mengapa customer kembali lagi?</h3>
                <ul>
                  <li>Konsultasi jujur dan tidak berbelit-belit</li>
                  <li>Pengerjaan rapi dengan suasana bengkel aktif</li>
                  <li>Booking fleksibel dan mudah dihubungi</li>
                </ul>
              </div>
            </div>
          </div>
        </section>


<!-- ================= GALERI ================= -->
<section class="section deferred-section" id="galeri">
          <div class="container">
            <div class="section-heading centered">
              <p class="eyebrow">Galeri Bengkel</p>
              <h2>Aktivitas Bengkel Kami</h2>
              <p>Beberapa suasana bengkel KRANJI AUTO TUNNING dalam aktivitas service kendaraan sehari-hari.</p>
            </div>

            <div class="gallery-grid">
              <figure class="card gallery-item gallery-item-wide gallery-item-landscape">
                <img
                  src="assets/galeri-2.jpg"
                  alt="Tampilan depan KRANJI AUTO TUNNING"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <figure class="card gallery-item gallery-item-tall">
                <img
                  src="assets/galeri-1.jpg"
                  alt="Mobil customer dalam proses pengerjaan"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <figure class="card gallery-item gallery-item-tall">
                <img
                  src="assets/galeri-3.jpg"
                    alt="Suasana area bengkel KRANJI AUTO TUNNING"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <figure class="card gallery-item gallery-item-square">
                <img
                  src="assets/galeri-4.jpg"
                  alt="Aktivitas bengkel dari area depan jalan"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
            </div>
          </div>
        </section>

<!-- ================= VISUAL WORKSHOP ================= -->
 <section class="section deferred-section visual-section" aria-labelledby="visual-title">
          <div class="container">
            <div class="section-heading centered visual-copy">
              <p class="eyebrow">Visual Workshop</p>
              <h2 id="visual-title">Nuansa Bengkel yang Aktif, Nyata, dan Siap Melayani Setiap Hari</h2>
              <p>
                Video singkat ini membantu customer melihat langsung atmosfer KRANJI AUTO TUNNING sebelum datang atau
                booking konsultasi.
              </p>
            </div>

            <div class="visual-grid">
              <article class="card visual-card">
                <div class="visual-media">
                  <video controls preload="metadata" muted playsinline poster="assets/galeri-1.jpg">
                    <source src="assets/showcase-1.mp4" type="video/mp4">
                    Browser Anda belum mendukung pemutaran video.
                  </video>
                </div>
                <div class="visual-body">
                  <h3>Workshop Aktif</h3>
                  <p>Potret suasana pengerjaan kendaraan di area bengkel.</p>
                </div>
              </article>

              <article class="card visual-card">
                <div class="visual-media">
                  <video controls preload="metadata" muted playsinline poster="assets/galeri-2.jpg">
                    <source src="assets/showcase-2.mp4" type="video/mp4">
                    Browser Anda belum mendukung pemutaran video.
                  </video>
                </div>
                <div class="visual-body">
                  <h3>Area Bengkel</h3>
                  <p>Suasana area depan bengkel dan kendaraan yang sedang ditangani.</p>
                </div>
              </article>

              <article class="card visual-card">
                <div class="visual-media">
                  <video controls preload="metadata" muted playsinline poster="assets/galeri-4.jpg">
                    <source src="assets/showcase-3.mp4" type="video/mp4">
                    Browser Anda belum mendukung pemutaran video.
                  </video>
                </div>
                <div class="visual-body">
                  <h3>Pelayanan Harian</h3>
                  <p>Aktivitas harian bengkel yang menggambarkan ritme kerja tim secara langsung.</p>
                </div>
              </article>
            </div>
          </div>
        </section>



<!-- ================= BOOKING ================= -->
<section class="section" id="booking">
  <div class="container">
    <div class="card booking-cta">
      <p class="eyebrow">Booking / Janji Online</p>
      <h2>Pesan slot servis langsung dari website</h2>
      <p>
        Lihat slot yang masih tersedia, isi data mobil Anda, lalu konfirmasi ke bengkel lewat WhatsApp.
        Pantau status pesanan kapan saja dari akun Anda.
      </p>

      <ol class="booking-steps">
        <li><span>1</span>Pilih tanggal dan slot</li>
        <li><span>2</span>Isi data diri dan data mobil</li>
        <li><span>3</span>Konfirmasi ke bengkel via WhatsApp</li>
      </ol>

      <div class="booking-cta-actions">
        <a href="booking.php" class="button button-primary">Booking Sekarang</a>
        <a
          href="<?= e(wa_link(WA_ADMIN, 'Halo KRANJI AUTO TUNNING, saya mau konsultasi.')) ?>"
          class="button button-secondary"
          target="_blank"
          rel="noreferrer"
        >
          Tanya via WhatsApp
        </a>
      </div>

      <p class="booking-cta-note">
        Booking memerlukan akun. Hanya ingin konsultasi? Cukup chat WhatsApp, tidak perlu booking.
      </p>
    </div>
  </div>
</section>

<!-- ================= TESTIMONI ================= -->
<section class="section deferred-section">
          <div class="container">
            <div class="section-heading centered">
              <p class="eyebrow">Testimoni Customer</p>
              <h2>Kesan yang rapi dan pelayanan yang bikin yakin</h2>
              <p>Contoh testimoni untuk menggambarkan pengalaman customer saat datang ke bengkel.</p>
            </div>

            <div class="grid grid-3">
              <article class="card testimonial-card">
                <p>
                  Tempatnya aktif, komunikatif, dan enak diajak konsultasi. Booking juga cepat karena langsung dibantu
                  via WhatsApp.
                </p>
                <strong>Rizky A.</strong>
                <span>Customer Service Ringan</span>
              </article>
              <article class="card testimonial-card">
                <p>
                  Penjelasannya jujur dan hasil pengerjaan terasa rapi. Cocok buat yang ingin bengkel dengan suasana
                  profesional tapi tetap ramah.
                </p>
                <strong>Dimas R.</strong>
                <span>Customer Konsultasi Kendaraan</span>
              </article>
              <article class="card testimonial-card">
                <p>
                  Dari pertama datang kesannya tertata dan nyaman. Enak untuk tanya kebutuhan mobil tanpa merasa
                  dibingungkan.
                </p>
                <strong>Farhan M.</strong>
                <span>Customer Service Kendaraan</span>
              </article>
            </div>
          </div>
        </section>

<!-- ================= FAQ ================= -->
<section class="section deferred-section">
          <div class="container faq-grid">
            <div class="section-heading">
              <p class="eyebrow">FAQ</p>
              <h2>Pertanyaan yang sering ditanyakan customer</h2>
              <p>Jawaban singkat ini membantu customer memahami alur konsultasi dan booking di KRANJI AUTO TUNNING.</p>
            </div>

            <div class="faq-list">
              <details class="card faq-item" open>
                <summary>Bagaimana cara booking?</summary>
                <p>Klik Booking Sekarang, pilih tanggal yang masih tersedia, isi data diri dan data mobil, lalu konfirmasi ke bengkel lewat WhatsApp. Anda perlu login terlebih dulu, dan status pesanan bisa dipantau di menu Riwayat.</p>
              </details>
              <details class="card faq-item">
                <summary>Apakah bisa konsultasi dulu sebelum datang?</summary>
                <p>Bisa, hubungi admin lewat WhatsApp kapan saja tanpa perlu booking.</p>
              </details>
              <details class="card faq-item">
                <summary>Apakah menerima perawatan dan perbaikan kendaraan?</summary>
                <p>Ya, kami melayani perawatan kendaraan, pengecekan, service kendaraan, hingga perbaikan mesin.</p>
              </details>
              <details class="card faq-item">
                <summary>Apakah bisa datang langsung ke bengkel?</summary>
                <p>Bisa, namun booking terlebih dahulu akan membantu kami menyiapkan slot dan waktu konsultasi yang lebih baik.</p>
              </details>
              <details class="card faq-item">
                <summary>Jam operasional bagaimana?</summary>
                <p>Untuk jadwal kunjungan terbaru, silakan hubungi admin melalui WhatsApp agar mendapat konfirmasi langsung.</p>
              </details>
            </div>
          </div>
        </section>

<!-- ================= KONTAK ================= -->
<section class="section deferred-section contact-section" id="kontak">
          <div class="container">
            <div class="card contact-bar">
              <div class="contact-copy">
                <p class="eyebrow">Kontak Cepat</p>
                <h2>Siap booking atau ingin tanya kebutuhan kendaraan Anda?</h2>
                <p>Tim KRANJI AUTO TUNNING siap membantu dengan respon cepat dan pendekatan yang profesional.</p>
              </div>

              <div class="contact-side">
                <div class="contact-badge">
                  <span>WhatsApp</span>
                  <strong>0857-7302-2115</strong>
                </div>
                <a
                  href="<?= e(wa_link(WA_ADMIN, 'Halo KRANJI AUTO TUNNING, saya ingin konsultasi.')) ?>"
                  class="button button-primary"
                  target="_blank"
                  rel="noreferrer"
                >
                  Hubungi Sekarang
                </a>
              </div>
            </div>
          </div>
        </section>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
        <div class="container footer-grid">
          <div class="footer-brand">
            <img src="assets/logo.png" alt="Logo KRANJI AUTO TUNNING" class="footer-logo" loading="lazy" decoding="async">
            <p>
              KRANJI AUTO TUNNING adalah bengkel mobil yang mengutamakan kualitas pengerjaan, komunikasi yang jelas, dan
              pengalaman service kendaraan yang nyaman.
            </p>
          </div>

          <div class="footer-column">
            <h3>Kontak</h3>
            <a href="https://wa.me/6285773022115" target="_blank" rel="noreferrer">WhatsApp: 0857-7302-2115</a>
            <p>Konsultasi, booking, dan janji online langsung ke admin.</p>
          </div>

          <div class="footer-column">
            <h3>Sosial Media</h3>
            <a href="https://www.instagram.com/kranjiautotuning?igsh=MTd1OWtqaWlib3FpcQ==" aria-label="Instagram KRANJI AUTO TUNNING">Instagram</a>
            <a href="https://www.tiktok.com/@reyshapermanaputra" aria-label="Tiktok KRANJI AUTO TUNNING">Tiktok</a>
          </div>
        </div>

        <div class="container footer-bottom">
          <p>&copy; 2026 KRANJI AUTO TUNNING. Seluruh hak cipta dilindungi.</p>
          <p>Siap menjadi partner bengkel mobil dan jasa mekanik yang profesional untuk kendaraan Anda.</p>
        </div>
      </footer>

</div>
<script src="assets/script.js"></script>
</body>
</html>