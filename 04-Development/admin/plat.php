<?php
include "_mulai.php";
wajib_peran(['admin']);

$plat  = trim($_GET['plat'] ?? '');
$hasil = $plat !== '' ? riwayat_plat($conn, $plat) : [];

admin_atas('Riwayat Servis per Plat', 'plat');
?>
<form method="get" class="baris" style="gap:8px;margin-bottom:12px">
  <input name="plat" value="<?= e($plat) ?>" placeholder="Nomor polisi, mis. B 1234 XYZ" style="flex:1;min-width:220px" required>
  <button class="btn" type="submit" style="margin:0">Cari</button>
</form>

<?php if($plat === ''): ?>
  <p class="mut">Masukkan nomor polisi untuk melihat seluruh riwayat servis kendaraan tersebut.</p>
<?php elseif(!$hasil): ?>
  <div class="card c">Riwayat untuk nomor polisi <b><?= e(strtoupper($plat)) ?></b> tidak ditemukan.</div>
<?php else: ?>
  <div class="card">
    <b><?= e($hasil[0]['nomor_polisi']) ?></b> • <?= e($hasil[0]['tipe']) ?>
    <div class="mut"><?= count($hasil) ?> kunjungan tercatat • Pemilik: <?= e($hasil[0]['nama']) ?></div>
  </div>
  <?php foreach($hasil as $r): ?>
  <div class="card">
    <div class="baris"><b><?= e(tgl_indo($r['tanggal'])) ?></b><span class="pill s-selesai"><?= e($r['status']) ?></span></div>
    <?php if($r['catatan_pekerjaan']): ?>
      <p><b>Catatan pekerjaan:</b><br><?= nl2br(e($r['catatan_pekerjaan'])) ?></p>
    <?php else: ?>
      <p class="mut">Tanpa catatan pekerjaan.</p>
    <?php endif; ?>
    
    <?php if(!empty($r['id_booking'])): ?>
      <a class="btn abu" style="margin-top: 12px;" href="kelola_detail.php?id=<?= (int)$r['id_booking'] ?>">Lihat Detail Pesanan</a>
    <?php else: ?>
      <span class="mut" style="display:block; margin-top:12px; font-size:12px;">Detail pesanan tidak tersedia.</span>
    <?php endif; ?>
    
  </div>
  <?php endforeach; ?>
<?php endif; ?>
<?php admin_bawah();