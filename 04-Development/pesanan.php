<?php
include "config/koneksi.php";
wajib_login('pesanan.php?id='.(int)($_GET['id'] ?? 0));
$u = user();

$p = ambil_pesanan($conn, $_GET['id'] ?? 0, (int)$u['id']);
if(!$p){ flash('Pesanan tidak ditemukan.', 'err'); redirect('riwayat.php'); }

$boleh = bisa_diubah($p);

layout_atas('Detail pesanan');
?>
<h1 class="judul">Detail pesanan</h1>

<div class="card">
  <div class="baris"><span class="mut">Ringkasan pesanan</span><?= pill($p['status']) ?></div>
  <b>Pesanan #<?= e($p['id_booking']) ?></b>
  <div class="mut"><?= e(tgl_indo($p['tanggal'])) ?> • <?= e($p['tipe_mobil']) ?></div>
</div>

<div class="card">
  <h4>Detail layanan</h4>
  <div class="grid3">
    <div><span class="mut">Tanggal</span><br><b><?= e(tgl_indo($p['tanggal'])) ?></b></div>
    <div><span class="mut">Kendaraan</span><br><b><?= e($p['tipe_mobil']) ?></b></div>
    <div><span class="mut">Plat</span><br><b><?= e($p['plat']) ?></b></div>
  </div>
  <p><span class="mut">Keluhan:</span><br><?= nl2br(e($p['keluhan'])) ?></p>
</div>

<div class="card"><h4>Alur status</h4><?= timeline_html($p) ?></div>

<div class="card">
  <h4>Aksi</h4>
  <?php if($boleh): ?>
    <p class="mut">Pesanan masih bisa dibatalkan.</p>
    <form method="post" action="pesanan_aksi.php" class="inl" onsubmit="return confirm('Batalkan pesanan ini?')">
      <?= csrf_field() ?><input type="hidden" name="aksi" value="batal"><input type="hidden" name="id" value="<?= (int)$p['id_booking'] ?>">
      <button class="btn abu" type="submit">Batalkan booking</button>
    </form>
  <?php elseif(in_array($p['status'], ['Pending','Disetujui'], true)): ?>
    <p class="mut">Perubahan sudah tidak bisa dilakukan (sudah lewat H-1). Hubungi bengkel via WhatsApp.</p>
  <?php endif; ?>

  <hr>
  <b>Hubungi bengkel</b><br>
  <a class="btn" target="_blank" rel="noreferrer" href="<?= e(wa_link(WA_ADMIN, pesan_tanya($p))) ?>">Hubungi bengkel via WhatsApp</a>
</div>

<p><a class="btn abu" href="riwayat.php">KEMBALI</a></p>
<?php layout_bawah();