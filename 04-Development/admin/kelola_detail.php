<?php
include "_mulai.php";
wajib_peran(['admin']);

$id = (int)($_GET['id'] ?? 0);
$p = db_one($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, p.id_akun, k.nomor_polisi, k.tipe 
    FROM booking_servis b
    JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
    JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
    WHERE b.id_booking=?", 'i', [$id]);

if(!$p){ flash('Pesanan tidak ditemukan.', 'err'); redirect('kelola_booking.php'); }
$aksi = transisi_status()[$p['status']] ?? [];
$wa = link_wa_pelanggan($p);

// Menentukan tombol mana yang WAJIB mengisi catatan
$wajib_catatan = ['Dibatalkan', 'Selesai'];

admin_atas('Detail Booking #'.$id, 'booking');
?>
<div class="card">
  <div class="baris"><b>#<?= e($p['id_booking']) ?></b><?= pill($p['status']) ?></div>
  <div class="mut">Tanggal servis: <?= e(tgl_indo($p['tanggal'])) ?> • Dicatat: <?= e(date('j M Y H:i', strtotime($p['waktu_pencatatan']))) ?></div>
</div>

<div class="dua">
  <div class="card">
    <h4>Pelanggan</h4>
    <b><?= e($p['nama']) ?></b> <?= $p['id_akun'] ? '' : '<span class="mut">(walk-in)</span>' ?><br>
    <span class="mut">WA:</span> <b><?= e(wa_tampil($p['nomor_whatsapp'])) ?></b><br>
    <?php if($wa): ?><a class="btn wa" target="_blank" href="<?= e($wa) ?>">Chat WhatsApp</a><?php endif; ?>
  </div>
  <div class="card">
    <h4>Kendaraan</h4>
    <b><?= e($p['tipe']) ?></b> • <?= e($p['nomor_polisi']) ?><br>
    <span class="mut">Keluhan Pelanggan:</span><br><?= nl2br(e($p['keluhan'])) ?>
  </div>
</div>

<div class="card"><h4>Alur status</h4><?= timeline_html($p) ?></div>

<?php if($aksi): ?>
<div class="card">
  <h4>Ubah Status</h4>
  
  <?php foreach($aksi as $ke): 
      // Jika tombolnya "Selesai" atau "Dibatalkan", input catatan diwajibkan.
      // Jika tombolnya "Disetujui" atau "Sedang Dikerjakan", input disembunyikan agar UI bersih.
      $perlu = in_array($ke, $wajib_catatan, true);
      $tampil_input = in_array($ke, ['Selesai', 'Dibatalkan', 'Ditolak'], true); 
      
      $placeholder = 'Catatan (opsional)';
      if($ke === 'Selesai') $placeholder = 'Catatan pekerjaan / sparepart (wajib diisi)';
      if($ke === 'Dibatalkan') $placeholder = 'Alasan pembatalan (wajib diisi)';
  ?>
  
  <form method="post" action="aksi.php" class="baris" style="margin-bottom:12px; border-bottom:1px solid var(--line); padding-bottom:12px;" onsubmit="return confirm('Ubah status ke <?= e($ke) ?>?')">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="ke" value="<?= e($ke) ?>">
    <input type="hidden" name="kembali" value="kelola_detail.php?id=<?= $id ?>">
    
    <div style="flex:1; min-width:200px;">
      <?php if($tampil_input): ?>
        <input name="catatan" maxlength="255" style="width:100%;" <?= $perlu ? 'required' : '' ?> 
               placeholder="<?= e($placeholder) ?>">
      <?php else: ?>
        <span class="mut" style="font-size:13px; display:block; padding-top:10px;">Lanjutkan proses ke tahap <?= e($ke) ?></span>
      <?php endif; ?>
    </div>
    
    <button class="btn" type="submit" style="margin:0;"><?= e(label_aksi()[$ke]) ?></button>
  </form>
  
  <?php endforeach; ?>
</div>
<?php else: ?>
<div class="card"><p class="mut">Status <b><?= e($p['status']) ?></b> adalah status akhir. Tidak ada perubahan status yang tersedia.</p></div>
<?php endif; ?>

<p><a class="btn abu" href="kelola_booking.php">KEMBALI</a></p>
<?php admin_bawah();