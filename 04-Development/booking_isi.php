<?php
include "config/koneksi.php";

$tgl = $_GET['tgl'] ?? '';
wajib_login('booking_isi.php?tgl='.preg_replace('/[^0-9-]/', '', $tgl));
$u = user();

$min  = date('Y-m-d', strtotime('+1 day'));
$maks = date('Y-m-d', strtotime('+'.(int)atur($conn, 'maks_hari').' days'));
if(!tanggal_valid($tgl) || $tgl < $min || $tgl > $maks){ flash('Pilih tanggal terlebih dulu.', 'err'); redirect('booking.php'); }

$i = slot_hari($conn, $tgl);
if($i['tutup'] || $i['sisa'] <= 0){
    flash('Tanggal itu tutup atau slotnya sudah penuh. Silakan pilih tanggal lain.', 'err');
    redirect('booking.php?bulan='.substr($tgl, 0, 7));
}

// Isi otomatis dari pesanan terakhir (jika ada)
$last = db_one($conn, "SELECT p.nomor_whatsapp AS no_wa, k.tipe AS tipe_mobil, k.nomor_polisi AS plat 
                       FROM booking_servis b
                       JOIN pelanggan p ON b.id_pelanggan = p.id_pelanggan
                       JOIN kendaraan k ON b.id_kendaraan = k.id_kendaraan
                       WHERE p.id_akun=? ORDER BY b.id_booking DESC LIMIT 1", 'i', [(int)$u['id']]);

layout_atas('Isi booking');
?>
<h1 class="judul">Form booking slot bengkel</h1>
<p class="mut c"><?= e(tgl_indo($tgl)) ?> · sisa <?= (int)$i['sisa'] ?> slot · <a href="booking.php?bulan=<?= e(substr($tgl, 0, 7)) ?>">ganti tanggal</a></p>

<form action="booking_simpan.php" method="POST" class="card">
  <?= csrf_field() ?>
  <input type="hidden" name="ft" value="<?= e(form_token()) ?>">
  <input type="hidden" name="tanggal" value="<?= e($tgl) ?>">

  <div class="kolom">
    <div>
      <h3>Data diri</h3>
      <label for="nama">Nama</label>
      <input id="nama" name="nama" maxlength="100" required value="<?= e($u['nama']) ?>">
      <label for="no_wa">No. WhatsApp</label>
      <input id="no_wa" name="no_wa" type="tel" required placeholder="085773022115" value="<?= e($last['no_wa'] ?? '') ?>">
    </div>
    <div class="garis">
      <h3>Data mobil</h3>
      <label for="tipe_mobil">Tipe mobil</label>
      <select id="tipe_mobil" name="tipe_mobil" required>
        <option value="">Pilih tipe Honda Civic</option>
        <?php foreach(tipe_mobil_daftar() as $t): ?><option <?= ($last['tipe_mobil'] ?? '') === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
      </select>
      <label for="plat">Plat nomor</label>
      <input id="plat" name="plat" maxlength="12" required placeholder="B 1234 XYZ" value="<?= e($last['plat'] ?? '') ?>">
      <label for="keluhan">Keluhan Kendaraan</label>
      <textarea id="keluhan" name="keluhan" rows="4" required placeholder="Contoh: Mesin bergetar saat idle, ingin tune up."></textarea>
    </div>
  </div>

  <div class="bawah">
    <div></div>
    <button class="btn" type="submit">Lanjut Booking</button>
  </div>
</form>
<?php layout_bawah();