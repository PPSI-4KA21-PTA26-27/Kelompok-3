<?php
/**
 * FILE: app/admin.php
 * Logika Bisnis Khusus Admin (Manajemen Status, Slot, dan Rekap)
 */

/**
 * Menormalisasi nomor polisi: huruf besar, tanpa spasi/simbol.
 * @param string $s Nomor polisi asli
 * @return string Nomor polisi bersih (contoh: B1234XYZ)
 */
if(!function_exists('normal_plat')){
    function normal_plat($s){
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string)$s)));
    }
}

/**
 * Membatasi akses halaman berdasarkan role user.
 * @param array $boleh Array role yang diizinkan (contoh: ['admin', 'owner'])
 */
function wajib_peran($boleh){
    $u = user();
    if(!$u) redirect('../auth/login.php');
    if(!in_array($u['role'], $boleh, true)) {
        redirect($u['role'] === 'owner' ? 'rekap.php' : '../home.php');
    }
}

/**
 * Mendefinisikan transisi status yang diizinkan (Sesuai SRS 5 Status).
 * @return array
 */
function transisi_status(){
    return [
        'Pending'           => ['Disetujui', 'Dibatalkan'],
        'Disetujui'         => ['Sedang Dikerjakan', 'Dibatalkan'],
        'Sedang Dikerjakan' => ['Selesai'],
    ];
}

/**
 * Label teks untuk tombol aksi di dashboard admin.
 * @return array
 */
function label_aksi(){
    return [
        'Disetujui'         => 'Konfirmasi',
        'Sedang Dikerjakan' => 'Mulai Dikerjakan',
        'Selesai'           => 'Tandai Selesai',
        'Dibatalkan'        => 'Batalkan',
    ];
}

/**
 * Memperbarui tabel rekap bulanan berdasarkan data aktual di booking_servis.
 * @param mysqli $conn Koneksi database
 * @param string|null $periode Format Y-m (contoh: 2026-11)
 */
function update_rekap($conn, $periode = null){
    $periode = $periode ?: date('Y-m');
    // Hanya hitung total, selesai, dan dibatalkan (Ditolak sudah dihapus)
    $data = db_one($conn, "SELECT COUNT(*) AS total,
        SUM(status='Selesai') AS selesai,
        SUM(status='Dibatalkan') AS dibatalkan
        FROM booking_servis WHERE DATE_FORMAT(tanggal, '%Y-%m') = ?", 's', [$periode]);

    if(!$data || (int)$data['total'] === 0){
        db_exec($conn, "DELETE FROM rekap WHERE periode = ?", 's', [$periode]);
        return;
    }

    $ringkasan = "Total: {$data['total']}. Selesai: {$data['selesai']}, Dibatalkan: {$data['dibatalkan']}.";
    $status_rekap = ((int)$data['selesai'] > 0) ? 'Ada Selesai' : 'Belum Ada Selesai';

    db_exec($conn, "INSERT INTO rekap (periode, jumlah_booking, status, ringkasan_operasional) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE jumlah_booking=VALUES(jumlah_booking), 
                    status=VALUES(status), ringkasan_operasional=VALUES(ringkasan_operasional)",
            'siss', [$periode, (int)$data['total'], $status_rekap, $ringkasan]);
}

/**
 * Mengubah status booking (JANTUNG aturan kuota).
 * @param mysqli $conn Koneksi database
 * @param int $id_booking ID pesanan
 * @param string $ke Status tujuan
 * @param string $catatan Alasan (wajib jika batal)
 * @return array [bool, string]
 */
function ubah_status_admin($conn, $id_booking, $ke, $catatan = ''){
    $catatan = trim($catatan);
    $b = db_one($conn, "SELECT * FROM booking_servis WHERE id_booking=?", 'i', [$id_booking]);
    if(!$b) return [false, 'Pesanan tidak ditemukan.'];

    $status_lama = $b['status'];
    $ke_valid = transisi_status()[$status_lama] ?? [];
    
    if(!in_array($ke, $ke_valid, true)) {
        return [false, 'Perubahan status tidak valid dari "'.$status_lama.'" ke "'.$ke.'".'];
    }
    if(in_array($ke, ['Dibatalkan'], true) && $catatan === ''){
        return [false, 'Alasan wajib diisi untuk pembatalan.'];
    }

    kunci_pesanan($conn);
    try {
        // 1. Pending → Disetujui: potong kuota -1
        if($status_lama === 'Pending' && $ke === 'Disetujui'){
            $slot = db_one($conn, "SELECT ketersediaan FROM slot_kapasitas WHERE tanggal_periode=?", 's', [$b['tanggal']]);
            if(!$slot || (int)$slot['ketersediaan'] <= 0) return [false, 'Kuota penuh. Tidak bisa dikonfirmasi.'];
            db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan - 1 WHERE tanggal_periode=?", 's', [$b['tanggal']]);
        }
        // 2. Disetujui → Dibatalkan: kembalikan kuota +1
        elseif($status_lama === 'Disetujui' && $ke === 'Dibatalkan'){
            db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan + 1 WHERE tanggal_periode=?", 's', [$b['tanggal']]);
        }

        // 3. Update status booking
        db_exec($conn, "UPDATE booking_servis SET status=? WHERE id_booking=?", 'si', [$ke, $id_booking]);

        // 4. Selesai → catat ke riwayat_servis
        if($ke === 'Selesai'){
            db_exec($conn, "INSERT INTO riwayat_servis (id_kendaraan, tanggal, status, catatan_pekerjaan)
                            VALUES (?, ?, 'Selesai', ?)
                            ON DUPLICATE KEY UPDATE status=VALUES(status), catatan_pekerjaan=VALUES(catatan_pekerjaan)",
                    'iss', [$b['id_kendaraan'], $b['tanggal'], $catatan === '' ? null : $catatan]);
        }

        // 5. Auto-update rekap bulan terkait
        update_rekap($conn, substr($b['tanggal'], 0, 7));

        return [true, 'Status diubah menjadi "'.$ke.'".'];
    } finally {
        lepas_kunci($conn);
    }
}

/**
 * Mencari daftar pesanan dengan filter dinamis (Pagination).
 */
function cari_pesanan($conn, $f, $limit = 20, $offset = 0){
    $w = ['1=1']; $t = ''; $v = [];
    if(($f['status'] ?? '') !== '' && isset(status_label()[$f['status']])){ 
        $w[] = 'b.status = ?'; $t .= 's'; $v[] = $f['status']; 
    }
    if(!empty($f['dari']) && tanggal_valid($f['dari']))     { $w[] = 'b.tanggal >= ?'; $t .= 's'; $v[] = $f['dari']; }
    if(!empty($f['sampai']) && tanggal_valid($f['sampai'])) { $w[] = 'b.tanggal <= ?'; $t .= 's'; $v[] = $f['sampai']; }
    $q = trim($f['q'] ?? '');
    if($q !== ''){
        $esc = addcslashes($q, '%_\\');
        $w[] = "(p.nama LIKE ? OR k.nomor_polisi LIKE ? OR p.nomor_whatsapp LIKE ?)";
        $t .= 'sss'; array_push($v, "%$esc%", "%$esc%", "%$esc%");
    }
    $where = implode(' AND ', $w);
    $total = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE $where", $t, $v)['n'];
    $rows = db_all($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
        FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE $where ORDER BY b.waktu_pencatatan DESC LIMIT ? OFFSET ?",
        $t.'ii', array_merge($v, [$limit, $offset]));
    return [$rows, $total];
}

/**
 * Menghitung slot yang sudah terpakai dari tabel booking_servis secara aktual.
 */
function hitung_terpakai_slot($conn, $tgl){
    return (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis 
                               WHERE tanggal=? AND status IN ('Disetujui','Sedang Dikerjakan','Selesai')",
                       's', [$tgl])['n'];
}

/**
 * Membuat pesanan Walk-in (Pelanggan datang langsung tanpa booking).
 */
function buat_walkin($conn, $in){
    if($in['nama'] === '') return [false, 'Nama wajib diisi.'];
    if(wa_nomor($in['no_wa']) === '') return [false, 'Nomor WhatsApp tidak valid.'];
    if(!in_array($in['tipe_mobil'], tipe_mobil_daftar(), true)) return [false, 'Pilih tipe Honda Civic.'];
    if(trim($in['keluhan']) === '') return [false, 'Keluhan wajib diisi.'];

    $plat = normal_plat($in['plat']);
    if(!preg_match('/^[A-Z]{1,2}[0-9]{1,4}[A-Z]{0,3}$/', $plat)) {
        return [false, 'Plat tidak valid. Contoh: B 1234 XYZ'];
    }

    kunci_pesanan($conn);
    try {
        $hari = date('Y-m-d');
        $slot = db_one($conn, "SELECT * FROM slot_kapasitas WHERE tanggal_periode=?", 's', [$hari]);
        if(!$slot){
            db_exec($conn, "INSERT INTO slot_kapasitas (tanggal_periode, kapasitas, ketersediaan) VALUES (?, 5, 5)", 's', [$hari]);
            $slot = ['ketersediaan'=>5];
        }
        if(strtoupper($slot['pengaturan_admin'] ?? '') === 'TUTUP') return [false, 'Hari ini ditutup.'];
        if((int)$slot['ketersediaan'] <= 0) return [false, 'Kuota hari ini penuh.'];

        db_exec($conn, "INSERT INTO pelanggan (id_akun, nama, nomor_whatsapp) VALUES (NULL, ?, ?)", 
                'ss', [$in['nama'], wa_nomor($in['no_wa'])]);
        $id_pelanggan = mysqli_insert_id($conn);

        $ken = db_one($conn, "SELECT id_kendaraan FROM kendaraan WHERE nomor_polisi=?", 's', [$plat]);
        if($ken){
            $id_kendaraan = $ken['id_kendaraan'];
            db_exec($conn, "UPDATE kendaraan SET id_pelanggan=? WHERE id_kendaraan=?", 'ii', [$id_pelanggan, $id_kendaraan]);
        } else {
            db_exec($conn, "INSERT INTO kendaraan (id_pelanggan, nomor_polisi, tipe) VALUES (?, ?, ?)", 
                    'iss', [$id_pelanggan, $plat, $in['tipe_mobil']]);
            $id_kendaraan = mysqli_insert_id($conn);
        }

        db_exec($conn, "INSERT INTO booking_servis (id_pelanggan, id_kendaraan, tanggal, keluhan, status) 
                        VALUES (?, ?, ?, ?, 'Sedang Dikerjakan')",
                'iiss', [$id_pelanggan, $id_kendaraan, $hari, $in['keluhan']]);
        $id_booking = mysqli_insert_id($conn);

        db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan - 1 WHERE tanggal_periode=?", 's', [$hari]);
        update_rekap($conn, substr($hari, 0, 7));
        return [true, $id_booking];
    } finally {
        lepas_kunci($conn);
    }
}

/**
 * Mengambil riwayat servis kendaraan berdasarkan plat nomor.
 */
function riwayat_plat($conn, $plat){
    $n = normal_plat($plat);
    if($n === '') return [];
    return db_all($conn, "SELECT r.*, k.nomor_polisi, k.tipe, p.nama 
                          FROM riwayat_servis r
                          JOIN kendaraan k ON r.id_kendaraan=k.id_kendaraan
                          JOIN pelanggan p ON k.id_pelanggan=p.id_pelanggan
                          WHERE k.nomor_polisi = ?
                          ORDER BY r.tanggal DESC", 's', [$n]);
}

function wa_tampil($n){ return strpos((string)$n, '62') === 0 ? '0'.substr($n, 2) : (string)$n; }

/**
 * Menyusun pesan WhatsApp otomatis untuk pelanggan berdasarkan status pesanan.
 */
function pesan_admin($p){
    $isi = [
        'Pending'=>'sudah kami terima dan sedang kami cek.',
        'Disetujui'=>'sudah dikonfirmasi. Silakan datang pada '.tgl_indo($p['tanggal']).'.',
        'Sedang Dikerjakan'=>'sedang dikerjakan.',
        'Selesai'=>'sudah selesai, silakan diambil.',
        'Dibatalkan'=>'telah dibatalkan.'
    ][$p['status']] ?? '';
    return "Halo {$p['nama']}, pesanan #{$p['id_booking']} (".tgl_indo($p['tanggal']).") $isi\nStatus dapat dipantau di menu Riwayat.";
}

function link_wa_pelanggan($p){
    $n = wa_nomor($p['nomor_whatsapp']);
    return $n === '' ? '' : wa_link($n, pesan_admin($p));
}

/**
 * Mengambil daftar booking pada tanggal tertentu untuk ditampilkan di kalender.
 */
function slot_daftar($conn, $tgl){
    return db_all($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
        FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE b.tanggal=? AND b.status IN ('Pending','Disetujui','Sedang Dikerjakan','Selesai')
        ORDER BY b.id_booking", 's', [$tgl]);
}

/**
 * Menyimpan pengaturan kapasitas slot harian oleh admin.
 */
function simpan_slot($conn, $tgl, $kap, $tutup, $alasan){
    if(!tanggal_valid($tgl)) return [false, 'Tanggal tidak valid.'];
    $kap = max(0, min(30, (int)$kap));

    $terpakai = hitung_terpakai_slot($conn, $tgl);
    if(!$tutup && $kap < $terpakai){
        return [false, 'Kapasitas tidak boleh kurang dari unit terpakai ('.$terpakai.').'];
    }

    $pengaturan = null;
    if($tutup) $pengaturan = 'TUTUP';
    elseif(trim($alasan) !== '') $pengaturan = substr(trim($alasan), 0, 100);

    $ketersediaanBaru = $tutup ? 0 : max(0, $kap - $terpakai);

    $slot = db_one($conn, "SELECT tanggal_periode FROM slot_kapasitas WHERE tanggal_periode=?", 's', [$tgl]);
    if($slot){
        db_exec($conn, "UPDATE slot_kapasitas SET kapasitas=?, ketersediaan=?, pengaturan_admin=? WHERE tanggal_periode=?",
            'iiss', [$kap, $ketersediaanBaru, $pengaturan, $tgl]);
    } else {
        db_exec($conn, "INSERT INTO slot_kapasitas (tanggal_periode, kapasitas, ketersediaan, pengaturan_admin) VALUES (?,?,?,?)",
            'siis', [$tgl, $kap, $ketersediaanBaru, $pengaturan]);
    }
    return [true, 'Pengaturan '.tgl_indo($tgl).' disimpan.'];
}

/**
 * Membuat tampilan kalender khusus admin.
 */
function kalender_admin($conn, $bulan, $sel){
    $bulan = bulan_valid($bulan);
    $awal  = $bulan.'-01';
    $akhir = $bulan.'-'.date('t', strtotime($awal));
    $info = [];
    for($t = strtotime($awal); $t <= strtotime($akhir); $t = strtotime('+1 day', $t)){
        $info[date('Y-m-d', $t)] = slot_hari($conn, date('Y-m-d', $t));
    }
    $nm = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $nav = function($b){ return e('kalender.php?bulan='.$b); };
    $h  = '<div class="kal"><div class="kal-h"><a href="'.$nav(date('Y-m', strtotime($awal.' -1 month'))).'">‹</a><b>'.
          $nm[(int)date('n', strtotime($awal)) - 1].' '.date('Y', strtotime($awal)).'</b><a href="'.
          $nav(date('Y-m', strtotime($awal.' +1 month'))).'">›</a></div><div class="kal-g">';
    foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $x) $h .= '<i>'.$x.'</i>';
    $h .= str_repeat('<span></span>', (int)date('w', strtotime($awal)));
    foreach($info as $d => $i){
        $terpakai = hitung_terpakai_slot($conn, $d);
        if($i['tutup'])                       { $c = 'k-shut'; $l = 'Tutup'; }
        elseif($terpakai >= $i['kapasitas'])  { $c = 'k-full'; $l = $terpakai.'/'.$i['kapasitas']; }
        else                                  { $c = 'k-ok';   $l = $terpakai.'/'.$i['kapasitas']; }
        if($d === $sel) $c .= ' k-sel';
        if($d === date('Y-m-d')) $c .= ' k-today';
        $h .= '<a class="'.$c.'" href="'.e('kalender.php?bulan='.$bulan.'&tgl='.$d).'">'.(int)substr($d, 8, 2).'<small>'.$l.'</small></a>';
    }
    return $h.'</div></div>';
}