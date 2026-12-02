<?php
include "_mulai.php";
wajib_peran(['admin']);
wajib_post();
csrf_wajib();

$id = (int)($_POST['id'] ?? 0);
$kembali = in_array($_POST['kembali'] ?? '', ['index.php', 'kelola_booking.php', 'status_servis.php'], true) 
         ? $_POST['kembali'] 
         : 'kelola_detail.php?id='.$id;

// Fitur 1: Simpan Catatan Pekerjaan
if(isset($_POST['aksi']) && $_POST['aksi'] === 'simpan_catatan'){
    $catatan = trim($_POST['catatan_pekerjaan'] ?? '');
    [$ok, $pesan] = simpan_catatan_admin($conn, $id, $catatan);
    flash($pesan, $ok ? 'ok' : 'err');
    redirect($kembali);
    exit;
}

// Fitur 2: Ubah Status (Konfirmasi, Batal, Selesai)
$ke = $_POST['ke'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
[$ok, $pesan] = ubah_status_admin($conn, $id, $ke, $catatan);
flash($pesan, $ok ? 'ok' : 'err');
redirect($kembali);