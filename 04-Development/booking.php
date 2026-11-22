<?php
include "config/koneksi.php";

$bulan = bulan_valid($_GET['bulan'] ?? date('Y-m'));
$min   = date('Y-m-d', strtotime('+1 day'));
$maks  = date('Y-m-d', strtotime('+'.(int)atur($conn, 'maks_hari').' days'));

// Tanggal yang dipilih dari kalender
$tgl = $_GET['tgl'] ?? '';
$i = null;
if(tanggal_valid($tgl) && $tgl >= $min && $tgl <= $maks) $i = slot_hari($conn, $tgl); else $tgl = '';
if($i && !user()) $_SESSION['setelah_login'] = 'booking_isi.php?tgl='.$tgl;   // kembali ke sini setelah login

layout_atas('Pilih slot booking');
?>
<h1 class="judul">Pilih slot booking</h1>
<p class="mut c">Bengkel buka mulai <?= e(jam_indo(atur($conn, 'jam_buka'))) ?>. Hari Minggu libur.
   Hanya ingin konsultasi? <a href="<?= e(wa_link(WA_ADMIN, 'Halo KRANJI AUTO TUNNING, saya mau konsultasi.')) ?>" target="_blank" rel="noreferrer">Tanya via WhatsApp</a>.</p>

<div class="dua">
  <div class="card">
    <?= kalender_html($conn, $bulan, ['mode'=>'pilih','url'=>'booking.php','terpilih'=>$tgl,'min'=>$min,'maks'=>$maks]) ?>
  </div>

  <div class="card">
  <?php if(!$i): ?>
    <h3>Pilih tanggal</h3>
    <p class="mut">Klik tanggal di kalender untuk melihat slot yang tersedia. Booking dibuka mulai besok sampai <?= (int)atur($conn, 'maks_hari') ?> hari ke depan.</p>
  <?php else: ?>
    <h3>Pilih slot yang tersedia</h3>
    <p class="mut"><?= e(tgl_indo($tgl)) ?></p>
    <?= bar_slot($i) ?>
    <?php if($i['tutup']): ?>
      <p class="mut">Bengkel tutup pada tanggal ini. Silakan pilih tanggal lain.</p>
    <?php elseif($i['sisa'] <= 0): ?>
      <p class="mut">Semua slot terpakai. Silakan pilih tanggal lain.</p>
    <?php elseif(user()): ?>
      <a class="btn penuh" href="booking_isi.php?tgl=<?= e($tgl) ?>">Pilih slot ini</a>
    <?php else: ?>
      <p class="mut">Login dulu untuk melanjutkan booking.</p>
      <a class="btn" href="auth/login.php">Login untuk booking</a><a class="btn abu" href="auth/register.php">Daftar akun</a>
    <?php endif; ?>
  <?php endif; ?>
  </div>
</div>
<?php layout_bawah();