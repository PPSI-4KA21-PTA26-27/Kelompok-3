<?php
include "_mulai.php";
wajib_peran(['admin', 'owner']);

$dari   = tanggal_valid($_GET['dari'] ?? '')   ? $_GET['dari']   : date('Y-m-01');
$sampai = tanggal_valid($_GET['sampai'] ?? '') ? $_GET['sampai'] : date('Y-m-d');
if($dari > $sampai) [$dari, $sampai] = [$sampai, $dari];

// Aggregate dari booking_servis
$rows = db_all($conn, "SELECT status, COUNT(*) AS n FROM booking_servis
    WHERE tanggal BETWEEN ? AND ? GROUP BY status", 'ss', [$dari, $sampai]);
$per_status = array_fill_keys(array_keys(status_label()), 0);
$total = 0;
foreach($rows as $r){ 
    if(isset($per_status[$r['status']])) {
        $per_status[$r['status']] = (int)$r['n']; 
        $total += (int)$r['n']; 
    }
}

// Riwayat rekap bulanan
$rekap_rows = db_all($conn, "SELECT * FROM rekap ORDER BY periode DESC LIMIT 12");

admin_atas('Rekapitulasi Booking', 'rekap');
?>

<form method="get" class="baris" style="gap:8px;margin-bottom:8px">
  <label class="mut" style="margin:0">Dari <input type="date" name="dari" value="<?= e($dari) ?>" style="width:auto"></label>
  <label class="mut" style="margin:0">Sampai <input type="date" name="sampai" value="<?= e($sampai) ?>" style="width:auto"></label>
  <button class="btn" type="submit" style="margin:0">Tampilkan</button>
</form>
<p class="mut">Periode <?= e(tgl_indo($dari)) ?> – <?= e(tgl_indo($sampai)) ?>.</p>

<div class="stat">
  <div class="card"><span class="mut">Total Booking</span><b><?= $total ?></b></div>
  <?php foreach($per_status as $s => $n): ?>
    <div class="card"><span class="mut"><?= e(status_label()[$s]) ?></span><b><?= $n ?></b></div>
  <?php endforeach; ?>
</div>

<!-- FITUR TOP 5 KELUHAN -->
<div class="card" style="margin-bottom: 14px;">
  <h3>Keluhan Paling Sering Masuk (Top 5)</h3>
  <p class="mut" style="margin-bottom: 16px;">Berdasarkan input teks pelanggan pada periode ini.</p>
  
  <?php 
  $sql_keluhan = "SELECT keluhan, COUNT(*) AS jumlah 
                  FROM booking_servis 
                  WHERE tanggal BETWEEN ? AND ? 
                  GROUP BY keluhan 
                  ORDER BY jumlah DESC 
                  LIMIT 5";
  $top_keluhan = db_all($conn, $sql_keluhan, 'ss', [$dari, $sampai]);
  ?>
  
  <?php if(!$top_keluhan): ?>
    <p class="mut">Belum ada data keluhan pada periode ini.</p>
  <?php else: ?>
    <?php foreach($top_keluhan as $tk): ?>
      <div style="margin-bottom: 12px;">
        <div class="baris">
          <span style="font-size: 14px; font-weight: 600;">"<?= e($tk['keluhan']) ?>"</span>
          <span class="mut"><?= $tk['jumlah'] ?> kali</span>
        </div>
        <div style="width: 100%; background: var(--line); height: 8px; border-radius: 4px; margin-top: 4px;">
          <!-- Gunakan max(1, $total) agar tidak terjadi error Division by Zero -->
          <div style="width: <?= ($tk['jumlah'] / max(1, $total)) * 100 ?>%; background: var(--btn); height: 8px; border-radius: 4px;"></div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div class="card">
  <h3>Rekap Bulanan (tabel rekap)</h3>
  <table style="width:100%;border-collapse:collapse">
    <tr><th style="text-align:left;padding:6px;border-bottom:1px solid var(--line)">Periode</th>
        <th style="text-align:right;padding:6px;border-bottom:1px solid var(--line)">Jumlah</th>
        <th style="text-align:left;padding:6px;border-bottom:1px solid var(--line)">Status</th>
        <th style="text-align:left;padding:6px;border-bottom:1px solid var(--line)">Ringkasan</th></tr>
    <?php foreach($rekap_rows as $r): ?>
      <tr>
        <td style="padding:6px;border-bottom:1px solid var(--line)"><?= e($r['periode']) ?></td>
        <td style="padding:6px;border-bottom:1px solid var(--line);text-align:right"><?= (int)$r['jumlah_booking'] ?></td>
        <td style="padding:6px;border-bottom:1px solid var(--line)"><?= e($r['status']) ?></td>
        <td style="padding:6px;border-bottom:1px solid var(--line)" class="mut"><?= e($r['ringkasan_operasional']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <?php if(!$rekap_rows): ?><p class="mut">Belum ada data rekap bulanan.</p><?php endif; ?>
</div>

<?php admin_bawah(); ?>