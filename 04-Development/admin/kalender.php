<?php
include "_mulai.php";
wajib_peran(['admin']);

$bulan = bulan_valid($_GET['bulan'] ?? date('Y-m'));
$tgl   = $_GET['tgl'] ?? '';
if(!tanggal_valid($tgl) || substr($tgl, 0, 7) !== $bulan){
    $tgl = (date('Y-m') === $bulan) ? date('Y-m-d') : $bulan.'-01';
}
$i     = slot_hari($conn, $tgl);
$mobil = slot_daftar($conn, $tgl);

admin_atas('Kapasitas Slot', 'kalender');
?>
<div class="dua">
  <div class="card"><?= kalender_admin($conn, $bulan, $tgl) ?></div>
  <div class="card">
    <h3><?= e(tgl_indo($tgl)) ?></h3>
    <?php $terpakai = hitung_terpakai_slot($conn, $tgl); ?>
    <p class="mut">
      <?= $terpakai ?> terpakai dari <?= (int)$i['kapasitas'] ?> slot
      <?= $i['tutup'] ? ' • <b class="telat">TUTUP</b>' : '' ?>
    </p>
    <?= bar_slot($i) ?>

    <form method="post" action="slot_simpan.php" style="margin-top:16px">
      <?= csrf_field() ?>
      <input type="hidden" name="tanggal" value="<?= e($tgl) ?>">
      <label>Kapasitas</label>
      <input type="number" name="kapasitas" min="0" max="30" value="<?= (int)$i['kapasitas'] ?>" style="width:100px">
      <label style="display:flex;gap:8px;align-items:center;margin-top:8px">
        <input type="checkbox" name="tutup" value="1" style="width:auto" <?= $i['tutup'] ? 'checked' : '' ?>> Tutup hari ini
      </label>
      <input name="alasan" maxlength="100" placeholder="Catatan/alasan (opsional)" style="width:100%;margin-top:6px"
             value="<?= e($i['tutup'] ? ($i['alasan'] ?? '') : '') ?>">
      <button class="btn" type="submit" style="margin-top:8px">Simpan</button>
    </form>
  </div>
</div>

<div class="card">
  <h3>Mobil pada tanggal ini (<?= count($mobil) ?>)</h3>
  <?php foreach($mobil as $p): ?>
    <div class="baris" style="padding:6px 0;border-top:1px solid var(--line)">
      <span><b><?= e($p['nomor_polisi']) ?></b> <span class="mut"><?= e($p['tipe']) ?> • <?= e($p['nama']) ?></span></span>
      <a href="kelola_detail.php?id=<?= (int)$p['id_booking'] ?>"><?= pill($p['status']) ?></a>
    </div>
  <?php endforeach; ?>
  <?php if(!$mobil): ?><p class="mut">Kosong.</p><?php endif; ?>
</div>
<?php admin_bawah();