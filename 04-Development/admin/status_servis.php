<?php
include "_mulai.php";
wajib_peran(['admin']);

// Ambil pesanan yang belum selesai
$sql = "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
        FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE b.status IN ('Pending', 'Disetujui', 'Sedang Dikerjakan')
        ORDER BY b.tanggal ASC, b.id_booking ASC";
$daftar = db_all($conn, $sql);

admin_atas('Status Servis', 'status_servis');
?>

<div class="card">
  <div class="baris" style="margin-bottom: 12px;">
    <h3>Daftar Pesanan Servis</h3>
    <span class="pill"><?= count($daftar) ?> Pesanan</span>
  </div>
  
  <?php foreach($daftar as $p): ?>
    <div class="card" style="background:var(--bg); margin-top:12px; border:1px solid var(--line)">
      <div class="baris">
        <div>
          <b style="font-size:1.1rem"><?= e($p['nomor_polisi']) ?></b> 
          <span class="mut"><?= e($p['tipe']) ?></span>
        </div>
        <div>
          <span class="mut" style="font-size:12px"><?= e(tgl_indo($p['tanggal'])) ?></span>
          <?= pill($p['status']) ?>
        </div>
      </div>
      <div class="mut" style="margin: 8px 0">Layanan: <?= e($p['keluhan']) ?></div>
      
      <div class="baris" style="justify-content:flex-start; gap:8px; margin-top:12px; flex-wrap: wrap;">
        <a class="btn abu" href="kelola_detail.php?id=<?= $p['id_booking'] ?>">Detail</a>
        
        <?php if($p['status'] === 'Pending'): ?>
          <form method="post" action="aksi.php" class="inl">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $p['id_booking'] ?>">
            <input type="hidden" name="ke" value="Disetujui">
            <input type="hidden" name="kembali" value="status_servis.php">
            <button class="btn" type="submit">Disetujui</button>
          </form>
        <?php elseif($p['status'] === 'Disetujui'): ?>
          <form method="post" action="aksi.php" class="inl">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $p['id_booking'] ?>">
            <input type="hidden" name="ke" value="Sedang Dikerjakan">
            <input type="hidden" name="kembali" value="status_servis.php">
            <button class="btn" type="submit">Mulai Servis</button>
          </form>
          <?php elseif($p['status'] === 'Sedang Dikerjakan'): ?>
          <form method="post" action="aksi.php" class="inl" style="display:flex; gap:4px;">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $p['id_booking'] ?>">
            <input type="hidden" name="ke" value="Selesai">
            <input type="hidden" name="kembali" value="status_servis.php">
            <!-- Tambahan input catatan wajib -->
            <input type="text" name="catatan" placeholder="Catatan pekerjaan (wajib)" required style="width:180px; padding:8px; border-radius:8px; border:1px solid var(--line); font-size:14px;">
            <button class="btn" type="submit">Selesai</button>
          </form>
        <?php endif; ?>
        
        <?php if(in_array($p['status'], ['Pending', 'Disetujui'])): ?>
          <form method="post" action="aksi.php" class="inl" style="display:flex; gap:4px;">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $p['id_booking'] ?>">
            <input type="hidden" name="ke" value="Dibatalkan">
            <input type="hidden" name="kembali" value="status_servis.php">
            <input type="text" name="catatan" placeholder="Alasan batal (wajib)" required style="width:150px; padding:8px; border-radius:8px; border:1px solid var(--line); font-size:14px;">
            <button class="btn abu" type="submit">Batalkan</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
  
  <?php if(!$daftar): ?>
    <p class="mut">Belum ada pesanan yang sedang berjalan.</p>
  <?php endif; ?>
</div>

<?php admin_bawah(); ?>