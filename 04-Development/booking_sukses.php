<?php
include "config/koneksi.php";
wajib_login('riwayat.php');
$p = ambil_pesanan($conn, $_GET['id'] ?? 0, (int)user()['id']);
if(!$p) redirect('riwayat.php');

layout_atas('Booking tercatat');
?>
<div class="sukses">
  <div class="cek">✓</div>
  <h1 class="judul" style="margin-bottom:6px">Slot Anda Diamankan</h1>
  <p>Pesanan <b>#<?= e($p['id_booking']) ?></b> tercatat untuk <?= e(tgl_indo($p['tanggal'])) ?>.<br>
     Slot ditahan sementara. <b>Menunggu konfirmasi bengkel</b> lewat WhatsApp.</p>
  <div class="dua dua-sama">
    <div class="card">
      <h3>Pantau riwayat pesanan</h3>
      <p class="mut">Lihat status pesanan Anda kapan saja.</p>
      <a class="btn penuh" href="riwayat.php">Lihat riwayat</a>
    </div>
    <div class="card">
      <h3>Konfirmasikan ke bengkel</h3>
      <p class="mut">Konfirmasikan pesanan Anda ke bengkel lewat WhatsApp.</p>
      <a class="btn wa penuh" target="_blank" rel="noreferrer" href="<?= e(wa_link(WA_ADMIN, pesan_konfirmasi($p))) ?>">Konfirmasi</a>
    </div>
  </div>
</div>
<?php layout_bawah();