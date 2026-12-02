<?php
include "_mulai.php";
wajib_peran(['admin']);

$hari = date('Y-m-d');
$slot_hari = slot_hari($conn, $hari);
$jml_pending = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis WHERE status='Pending'")['n'];
$jml_aktif   = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis WHERE status IN ('Disetujui','Sedang Dikerjakan')")['n'];
$jml_selesai = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis WHERE status='Selesai' AND DATE_FORMAT(tanggal,'%Y-%m')=?", 's', [date('Y-m')])['n'];

$pending = db_all($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
    FROM booking_servis b
    JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
    JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
    WHERE b.status='Pending' ORDER BY b.waktu_pencatatan ASC LIMIT 10");

$di_bengkel = db_all($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
    FROM booking_servis b
    JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
    JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
    WHERE b.status IN ('Disetujui','Sedang Dikerjakan') AND b.tanggal <= ?
    ORDER BY b.tanggal ASC", 's', [$hari]);

admin_atas('Ringkasan', 'ringkasan');
?>
<div class="stat">
  <div class="card"><span class="mut">Menunggu konfirmasi</span><b><?= $jml_pending ?></b></div>
  <div class="card"><span class="mut">Slot hari ini</span><b><?= (int)$slot_hari['ketersediaan'] ?>/<?= (int)$slot_hari['kapasitas'] ?></b></div>
  <div class="card"><span class="mut">Aktif dikerjakan</span><b><?= $jml_aktif ?></b></div>
  <div class="card"><span class="mut">Selesai bulan ini</span><b><?= $jml_selesai ?></b></div>
</div>

<?php if($pending): ?>
<h3>Perlu konfirmasi (<?= count($pending) ?>)</h3>
<?php foreach($pending as $p) echo kartu_pesanan($p, 'index.php'); ?>
<?php else: ?>
<div class="card">Tidak ada pesanan baru. Semua sudah ditangani. 🎉</div>
<?php endif; ?>

<div class="dua">
  <div class="card"><h3>Slot hari ini</h3><p class="mut"><?= e(tgl_indo($hari)) ?></p><?= bar_slot($slot_hari) ?></div>
  <div class="card">
    <h3>Mobil aktif di bengkel (<?= count($di_bengkel) ?>)</h3>
    <?php foreach($di_bengkel as $p): ?>
      <div class="baris" style="padding:6px 0;border-top:1px solid var(--line)">
        <span><b><?= e($p['nomor_polisi']) ?></b> <span class="mut"><?= e($p['tipe']) ?> • <?= e($p['nama']) ?></span></span>
        <a href="kelola_detail.php?id=<?= (int)$p['id_booking'] ?>"><?= pill($p['status']) ?></a>
      </div>
    <?php endforeach; ?>
    <?php if(!$di_bengkel): ?><p class="mut">Belum ada mobil di bengkel.</p><?php endif; ?>
  </div>
</div>
<?php admin_bawah();