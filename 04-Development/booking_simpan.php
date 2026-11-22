<?php
include "config/koneksi.php";
wajib_post();
wajib_login();
csrf_wajib();
$u = user();

function balik($pesan){
    echo "<script>alert(".json_encode($pesan).");history.back();</script>";
    exit;
}

$in = [
    'nama'       => trim($_POST['nama'] ?? ''),
    'no_wa'      => trim($_POST['no_wa'] ?? ''),
    'tipe_mobil' => $_POST['tipe_mobil'] ?? '',
    'plat'       => strtoupper(preg_replace('/\s+/', ' ', trim($_POST['plat'] ?? ''))),
    'tanggal'    => $_POST['tanggal'] ?? '',
    'keluhan'    => trim($_POST['keluhan'] ?? ''),
];

// Validasi Sederhana
if($in['nama'] === '') balik('Nama wajib diisi.');
if(wa_nomor($in['no_wa']) === '') balik('Nomor WhatsApp tidak valid.');
if(!in_array($in['tipe_mobil'], tipe_mobil_daftar(), true)) balik('Pilih tipe mobil Honda Civic.');
$plat_raw = trim($in['plat']);
if(!preg_match('/^[A-Za-z]{1,2}[ ]?[0-9]{1,4}[ ]?[A-Za-z]{0,3}$/', $plat_raw)) 
    balik('Plat nomor tidak valid. Contoh: B 1234 XYZ');
if($in['keluhan'] === '') balik('Keluhan wajib diisi.');

// Token sekali pakai (anti double submit)
if(!form_token_pakai($_POST['ft'] ?? '')){
    flash('Pesanan Anda sudah tercatat. Cek statusnya di riwayat.');
    redirect('riwayat.php');
}

[$ok, $hasil] = buat_pesanan($conn, (int)$u['id'], $in);
if(!$ok){
    flash($hasil, 'err');
    redirect('booking.php?bulan='.substr($in['tanggal'], 0, 7));
}
redirect('booking_sukses.php?id='.$hasil);