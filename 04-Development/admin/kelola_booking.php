<?php
include "_mulai.php";
wajib_peran(['admin']);

$f = ['q'=>trim($_GET['q'] ?? ''), 'status'=>$_GET['status'] ?? '', 'dari'=>$_GET['dari'] ?? '', 'sampai'=>$_GET['sampai'] ?? ''];
$per = 20;
$hal = max(1, (int)($_GET['hal'] ?? 1));
[$daftar, $total] = cari_pesanan($conn, $f, $per, ($hal - 1) * $per);
$halTotal = max(1, (int)ceil($total / $per));
$qs = function($h) use($f){ return e('kelola_booking.php?'.http_build_query(array_filter($f, 'strlen') + ['hal' => $h])); };

admin_atas('Daftar Booking', 'booking');
?>
<form method="get" class="filter">
  <div><label for="q">Cari</label><input id="q" name="q" value="<?= e($f['q']) ?>" placeholder="Nama / plat / WA"></div>
  <div><label for="status">Status</label>
    <select id="status" name="status"><option value="">Semua</option>
      <?php foreach(status_label() as $k => $l): ?><option value="<?= e($k) ?>" <?= $f['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select></div>
  <div><label>Dari</label><input type="date" name="dari" value="<?= e($f['dari']) ?>"></div>
  <div><label>Sampai</label><input type="date" name="sampai" value="<?= e($f['sampai']) ?>"></div>
  <button class="btn" type="submit" style="margin:0">Terapkan</button>
</form>
<p class="mut"><?= $total ?> booking • halaman <?= $hal ?>/<?= $halTotal ?></p>
<?php foreach($daftar as $p) echo kartu_pesanan($p, 'kelola_booking.php'); ?>
<?php if(!$daftar): ?><div class="card c">Belum ada data.</div><?php endif; ?>
<?php if($halTotal > 1): ?>
<p>
  <?php if($hal > 1): ?><a class="btn abu" href="<?= $qs($hal - 1) ?>">‹ Sebelumnya</a><?php endif; ?>
  <?php if($hal < $halTotal): ?><a class="btn abu" href="<?= $qs($hal + 1) ?>">Berikutnya ›</a><?php endif; ?>
</p>
<?php endif; ?>
<?php admin_bawah();