<?php
include "config/koneksi.php";
wajib_login('riwayat.php');
$u = user();

$sql = "SELECT b.*, k.nomor_polisi AS plat, k.tipe AS tipe_mobil 
        FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan = p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan = k.id_kendaraan
        WHERE p.id_akun = ? 
        ORDER BY b.tanggal DESC, b.id_booking DESC";
$daftar = db_all($conn, $sql, 'i', [(int)$u['id']]);

layout_atas('Riwayat pesanan');
?>
<h1 class="judul">Riwayat pesanan</h1>

<div class="card akun">
  <div class="avatar"><?= e(strtoupper(substr($u['nama'], 0, 1))) ?></div>
  <div><b><?= e($u['nama']) ?></b><div class="mut"><?= count($daftar) ?> pesanan</div></div>
</div>

<div class="baris" style="margin-bottom:12px">
  <b>Daftar Pesanan</b>
</div>

<?php foreach($daftar as $p): ?>
<div class="card">
  <div class="baris">
    <b>Pesanan #<?= e($p['id_booking']) ?></b><?= pill($p['status']) ?>
  </div>
  <div class="mut"><?= e(tgl_indo($p['tanggal'])) ?> • <?= e($p['tipe_mobil']) ?> • <?= e($p['plat']) ?></div>
  <div style="margin-top:8px">
    <span class="mut">Keluhan</span><br><?= nl2br(e($p['keluhan'])) ?>
  </div>
  <a class="btn abu" style="margin-top:10px" href="pesanan.php?id=<?= (int)$p['id_booking'] ?>">Detail Pesanan</a>
</div>
<?php endforeach; ?>

<?php if(!$daftar): ?>
  <div class="card c"><p>Belum ada pesanan.</p><a class="btn" href="booking.php">Booking sekarang</a></div>
<?php endif; ?>

<p><a class="btn abu" href="home.php">KEMBALI</a></p>
<?php layout_bawah();