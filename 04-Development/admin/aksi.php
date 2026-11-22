<?php
include "_mulai.php";
wajib_peran(['admin']);
wajib_post();
csrf_wajib();

$id = (int)($_POST['id'] ?? 0);
$ke = $_POST['ke'] ?? '';
$catatan = trim($_POST['catatan'] ?? '');
$kembali = in_array($_POST['kembali'] ?? '', ['index.php', 'booking.php'], true) 
         ? $_POST['kembali'] 
         : 'detail.php?id='.$id;

[$ok, $pesan] = ubah_status_admin($conn, $id, $ke, $catatan);
flash($pesan, $ok ? 'ok' : 'err');
redirect($kembali);