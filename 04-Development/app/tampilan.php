<?php
/**
 * FILE: app/tampilan.php
 * Fungsi Bantuan untuk Menampilkan UI (View) di Sisi Pelanggan
 */

/**
 * Menampilkan bagian atas halaman (Header).
 */
function layout_atas($judul){
    $u = user();
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'.
         '<meta name="viewport" content="width=device-width, initial-scale=1">'.
         '<title>'.e($judul).' - KRANJI AUTO TUNNING</title>'.
         '<link rel="stylesheet" href="assets/user.css"></head><body>'.
         '<header class="top"><div class="wrap bar">'.
         '<a href="home.php"><img src="assets/logo.png" alt="KRANJI AUTO TUNNING" class="logo"></a><nav>'.
         '<a href="home.php">Home</a><a href="booking.php">Booking</a>';
    if($u) echo '<a href="riwayat.php">Riwayat</a><span class="nama">'.e($u['nama']).'</span><a href="auth/logout.php">Logout</a>';
    else   echo '<a href="auth/login.php">Login</a><a href="auth/register.php">Daftar</a>';
    echo '</nav></div></header><main class="wrap">'.flash_tampil();
}

/**
 * Menampilkan bagian bawah halaman (Footer).
 */
function layout_bawah(){ echo '</main></body></html>'; }

/**
 * Membuat badge status berwarna. Sanitasi spasi jadi '-' agar class CSS valid.
 */
function pill($status){
    $l   = status_label();
    $cls = 's-' . strtolower(str_replace(' ', '-', $status));
    return '<span class="pill '.e($cls).'">'.e($l[$status] ?? $status).'</span>';
}

/**
 * Membuat visual bar slot untuk satu tanggal: merah = terpakai, hijau = tersedia.
 */
function bar_slot($i){
    if($i['tutup']) return '<div class="bar-slot x">Tutup'.($i['alasan'] ? ' · '.e($i['alasan']) : '').'</div>';
    $terpakai = max(0, (int)$i['kapasitas'] - (int)$i['ketersediaan']);
    $h = '';
    for($k = 0; $k < (int)$i['kapasitas']; $k++){
        $h .= $k < $terpakai ? '<div class="bar-slot u">Slot terpakai</div>' : '<div class="bar-slot f">Slot tersedia</div>';
    }
    return $h;
}

/**
 * Membuat alur status vertikal (Timeline) untuk pelanggan.
 * Sesuai 5 status SRS C-03: Pending, Disetujui, Sedang Dikerjakan, Selesai, Dibatalkan.
 */
function timeline_html($p){
    $s = $p['status'];
    if($s === 'Dibatalkan')
        return '<p class="mut">Status: <b>'.e(status_label()[$s] ?? $s).'</b>. Slot sudah dilepas.</p>';

    $langkah = [
        ['Pending',           'Pending (Menunggu)',  'Menunggu konfirmasi admin'],
        ['Disetujui',         'Disetujui',           'Bengkel menerima pesanan Anda'],
        ['Sedang Dikerjakan', 'Sedang Dikerjakan',   'Mobil sedang diservis'],
        ['Selesai',           'Selesai',             'Servis selesai'],
    ];
    $idx = array_search($s, array_column($langkah, 0), true);
    if($idx === false) $idx = 0;

    $h = '<ul class="tl">';
    foreach($langkah as $k => $l){
        $cls = ($k <= $idx ? 'd' : '') . ($k === $idx ? ' now' : '');
        $h  .= '<li class="'.$cls.'"><b>'.e($l[1]).'</b>'.
               ($k === $idx ? '<br><span class="mut">'.e($l[2]).'</span>' : '').'</li>';
    }
    return $h.'</ul>';
}