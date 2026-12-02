<?php
/**
 * FILE: app/slot.php
 * Logika Ketersediaan Slot, Kalender, dan Penguncian Database (GET_LOCK)
 */

/**
 * Mengambil pengaturan default sistem.
 */
function atur($conn, $kunci){
    // Penambahan 'jam_buka' untuk memperbaiki tampilan kosong di booking.php
    $p = ['kapasitas_default' => '5', 'maks_hari' => '30', 'jam_buka' => '08:00'];
    return $p[$kunci] ?? '';
}

/**
 * Menghitung ketersediaan slot servis pada tanggal tertentu.
 * Termasuk mengecek apakah tanggal tersebut hari Minggu (libur) atau ditutup admin.
 */
function slot_hari($conn, $tgl) {
    $s = db_one($conn, "SELECT * FROM slot_kapasitas WHERE tanggal_periode=?", 's', [$tgl]);
    $is_sunday = (date('w', strtotime($tgl)) == '0');

    if(!$s) {
        if($is_sunday) {
            return ['tanggal'=>$tgl, 'kapasitas'=>5, 'ketersediaan'=>0, 'sisa'=>0,
                    'tutup'=>true, 'alasan'=>'Libur Minggu'];
        }
        db_exec($conn, "INSERT INTO slot_kapasitas (tanggal_periode, kapasitas, ketersediaan) VALUES (?, 5, 5)", 's', [$tgl]);
        return ['tanggal'=>$tgl, 'kapasitas'=>5, 'ketersediaan'=>5, 'sisa'=>5, 'tutup'=>false, 'alasan'=>''];
    }

    $admin_tutup = (strtoupper(trim($s['pengaturan_admin'] ?? '')) === 'TUTUP');
    $pengaturan_kosong = trim($s['pengaturan_admin'] ?? '') === '';
    $tutup = $admin_tutup || ($is_sunday && $pengaturan_kosong);
    $alasan = $admin_tutup ? 'Ditutup admin'
            : ($is_sunday && $pengaturan_kosong ? 'Libur Minggu' : ($s['pengaturan_admin'] ?? ''));

    return [
        'tanggal'      => $tgl,
        'kapasitas'    => $s['kapasitas'],
        'ketersediaan' => $s['ketersediaan'],
        'sisa'         => $s['ketersediaan'],
        'tutup'        => $tutup,
        'alasan'       => $alasan
    ];
}

/**
 * Mengunci database (GET_LOCK) untuk mencegah Race Condition saat booking.
 */
function kunci_pesanan($conn){ db_one($conn, "SELECT GET_LOCK('krj_pesanan', 5) AS k"); }

/**
 * Melepas kunci database.
 */
function lepas_kunci($conn){ db_one($conn, "SELECT RELEASE_LOCK('krj_pesanan') AS k"); }

/**
 * Membuat HTML kalender untuk pelanggan.
 */
function kalender_html($conn, $bulan, $o){
    $bulan = bulan_valid($bulan);
    $awal  = $bulan.'-01';
    $akhir = $bulan.'-'.date('t', strtotime($awal));
    $info = [];
    for($t = strtotime($awal); $t <= strtotime($akhir); $t = strtotime('+1 day', $t)){
        $info[date('Y-m-d', $t)] = slot_hari($conn, date('Y-m-d', $t));
    }
    $mode = $o['mode']; $base = $o['url']; $param = $o['param'] ?? [];
    $sel = $o['terpilih'] ?? ''; $min = $o['min'] ?? ''; $maks = $o['maks'] ?? '';
    $nm = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $nav = function($b) use($base, $param){ return e($base.'?'.http_build_query($param + ['bulan' => $b])); };

    $h = '<div class="kal"><div class="kal-h"><a href="'.$nav(date('Y-m', strtotime($awal.' -1 month'))).'">‹</a><b>'.
         $nm[(int)date('n', strtotime($awal)) - 1].' '.date('Y', strtotime($awal)).'</b><a href="'.
         $nav(date('Y-m', strtotime($awal.' +1 month'))).'">›</a></div><div class="kal-g">';
    foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $x) $h .= '<i>'.$x.'</i>';
    $h .= str_repeat('<span></span>', (int)date('w', strtotime($awal)));

    foreach($info as $d => $i){
        if($i['tutup'])         { $c = 'k-shut'; $l = $i['alasan'] ?: 'Tutup'; }
        elseif($i['sisa'] <= 0) { $c = 'k-full'; $l = 'PENUH'; }
        else                    { $c = $i['sisa'] <= 1 ? 'k-low' : 'k-ok'; $l = 'Sisa '.$i['sisa']; }
        $luar = $d < $min || $d > $maks;
        $mati = $luar || $i['tutup'] || $i['sisa'] <= 0;
        if($luar){ $c = 'k-off'; $l = ''; }
        if($d === $sel) $c .= ' k-sel';
        if($d === date('Y-m-d')) $c .= ' k-today';
        $isi = (int)substr($d, 8, 2).'<small>'.$l.'</small>';
        if($mati) $h .= '<div class="'.$c.' k-mati">'.$isi.'</div>';
        else      $h .= '<a class="'.$c.'" href="'.e($base.'?'.http_build_query($param + ['bulan' => $bulan, 'tgl' => $d])).'">'.$isi.'</a>';
    }
    return $h.'</div></div>';
}