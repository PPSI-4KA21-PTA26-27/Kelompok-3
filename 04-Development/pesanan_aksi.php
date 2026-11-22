<?php
include "config/koneksi.php";
wajib_post();
wajib_login();
csrf_wajib();

$p = ambil_pesanan($conn, $_POST['id'] ?? 0, (int)user()['id']);
if(!$p){ flash('Pesanan tidak ditemukan.', 'err'); redirect('riwayat.php'); }

$aksi = $_POST['aksi'] ?? '';
if($aksi === 'batal'){
    if(batalkan_pesanan($conn, $p)) flash('Pesanan dibatalkan.');
    else flash('Pesanan ini tidak bisa dibatalkan lagi. Hubungi bengkel via WhatsApp.', 'err');
    redirect('riwayat.php');
}