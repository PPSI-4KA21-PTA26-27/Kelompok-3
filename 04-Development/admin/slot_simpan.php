<?php
include "_mulai.php";
wajib_peran(['admin']);
wajib_post();
csrf_wajib();

$tgl = $_POST['tanggal'] ?? '';
kunci_pesanan($conn);
try {
    [$ok, $pesan] = simpan_slot(
        $conn,
        $tgl,
        $_POST['kapasitas'] ?? 0,
        isset($_POST['tutup']),
        $_POST['alasan'] ?? ''
    );
} finally {
    lepas_kunci($conn);
}
flash($pesan, $ok ? 'ok' : 'err');
redirect('kalender.php'.(tanggal_valid($tgl) ? '?bulan='.substr($tgl, 0, 7).'&tgl='.$tgl : ''));