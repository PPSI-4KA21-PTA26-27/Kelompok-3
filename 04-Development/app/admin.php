<?php
/**
 * FILE: app/admin.php
 * Deskripsi: Logika Bisnis Khusus Admin (Manajemen Status, Slot, dan Rekap)
 */

/**
 * Fungsi: Menormalisasi nomor polisi.
 * Penjelasan: Mengubah semua huruf menjadi kapital dan menghapus spasi/simbol
 * agar plat "b 1208 oke" dan "B1208OKE" dianggap sebagai kendaraan yang sama.
 * @param string $s Nomor polisi asli
 * @return string Nomor polisi bersih (contoh: B1208OKE)
 */
if(!function_exists('normal_plat')){
    function normal_plat($s){
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim((string)$s)));
    }
}

/**
 * Fungsi: Membatasi akses halaman berdasarkan role user.
 * Penjelasan: Mencegah pelanggan biasa mengakses halaman dashboard admin.
 * @param array $boleh Array role yang diizinkan (contoh: ['admin', 'owner'])
 */
function wajib_peran($boleh){
    $u = user();
    if(!$u) redirect('../auth/login.php'); // Jika belum login, tendang ke halaman login
    
    // Jika role user tidak ada di dalam daftar $boleh, tendang kembali
    if(!in_array($u['role'], $boleh, true)) {
        redirect($u['role'] === 'owner' ? 'rekap.php' : '../home.php');
    }
}

/**
 * Fungsi: Mendefinisikan transisi status yang diizinkan.
 * Penjelasan: Sesuai SRS, status hanya bisa berjalan maju. 
 * Tidak boleh dari "Pending" langsung ke "Selesai".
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
 * Fungsi: Label teks untuk tombol aksi di dashboard admin.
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
 * Fungsi: Memperbarui tabel rekap bulanan (Tabel: rekap).
 * Penjelasan: Setiap kali ada pesanan masuk, selesai, atau batal, 
 * fungsi ini otomatis menghitung ulang total operasional bulan tersebut.
 * @param mysqli $conn Koneksi database
 * @param string|null $periode Format Y-m (contoh: 2026-11)
 */
function update_rekap($conn, $periode = null){
    $periode = $periode ?: date('Y-m'); // Jika kosong, pakai bulan ini
    
    // Hitung total booking, jumlah selesai, dan jumlah batal
    $data = db_one($conn, "SELECT COUNT(*) AS total,
        SUM(status='Selesai') AS selesai,
        SUM(status='Dibatalkan') AS dibatalkan
        FROM booking_servis WHERE DATE_FORMAT(tanggal, '%Y-%m') = ?", 's', [$periode]);

    // Jika tidak ada data di bulan itu, hapus baris rekap lama
    if(!$data || (int)$data['total'] === 0){
        db_exec($conn, "DELETE FROM rekap WHERE periode = ?", 's', [$periode]);
        return;
    }

    // Buat ringkasan teks untuk laporan
    $ringkasan = "Total: {$data['total']}. Selesai: {$data['selesai']}, Dibatalkan: {$data['dibatalkan']}.";
    $status_rekap = ((int)$data['selesai'] > 0) ? 'Ada Selesai' : 'Belum Ada Selesai';

    // Simpan ke tabel rekap (jika sudah ada, timpa/update)
    db_exec($conn, "INSERT INTO rekap (periode, jumlah_booking, status, ringkasan_operasional) 
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE jumlah_booking=VALUES(jumlah_booking), 
                    status=VALUES(status), ringkasan_operasional=VALUES(ringkasan_operasional)",
            'siss', [$periode, (int)$data['total'], $status_rekap, $ringkasan]);
}

/**
 * Fungsi: Mengubah status booking (Jantung aturan kuota).
 * @param mysqli $conn Koneksi database
 * @param int $id_booking ID pesanan
 * @param string $ke Status tujuan
 * @param string $catatan Alasan (wajib jika batal/selesai)
 * @return array [bool, string]
 */
function ubah_status_admin($conn, $id_booking, $ke, $catatan = ''){
    $catatan = trim($catatan);
    $b = db_one($conn, "SELECT * FROM booking_servis WHERE id_booking=?", 'i', [$id_booking]);
    if(!$b) return [false, 'Pesanan tidak ditemukan.'];

    $status_lama = $b['status'];
    $ke_valid = transisi_status()[$status_lama] ?? [];
    
    // 1. Validasi: Apakah status baru diizinkan dari status lama?
    if(!in_array($ke, $ke_valid, true)) {
        return [false, 'Perubahan status tidak valid dari "'.$status_lama.'" ke "'.$ke.'".'];
    }
    
    // 2. Validasi: Catatan wajib diisi untuk pembatalan dan penyelesaian servis
    if(in_array($ke, ['Dibatalkan', 'Selesai'], true) && $catatan === ''){
        return [false, 'Catatan/Alasan wajib diisi untuk proses ini.'];
    }

    // Kunci database sementara agar tidak terjadi bentrok (GET_LOCK)
    kunci_pesanan($conn);
    try {
        // 3. LOGIKA KUOTA: Pending → Disetujui (Potong kuota -1)
        if($status_lama === 'Pending' && $ke === 'Disetujui'){
            $slot = db_one($conn, "SELECT ketersediaan FROM slot_kapasitas WHERE tanggal_periode=?", 's', [$b['tanggal']]);
            if(!$slot || (int)$slot['ketersediaan'] <= 0) return [false, 'Kuota penuh. Tidak bisa dikonfirmasi.'];
            
            // Kurangi kuota
            db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan - 1 WHERE tanggal_periode=?", 's', [$b['tanggal']]);
        }
        // 4. LOGIKA KUOTA: Disetujui → Dibatalkan (Kembalikan kuota +1)
        elseif($status_lama === 'Disetujui' && $ke === 'Dibatalkan'){
            db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan + 1 WHERE tanggal_periode=?", 's', [$b['tanggal']]);
        }

        // 5. Update status booking ke database
        db_exec($conn, "UPDATE booking_servis SET status=? WHERE id_booking=?", 'si', [$ke, $id_booking]);

        // 6. Jika status berubah menjadi 'Selesai', catat ke tabel riwayat_servis
        if($ke === 'Selesai'){
            db_exec($conn, "INSERT INTO riwayat_servis (id_kendaraan, tanggal, status, catatan_pekerjaan)
                            VALUES (?, ?, 'Selesai', ?)
                            ON DUPLICATE KEY UPDATE status=VALUES(status), catatan_pekerjaan=VALUES(catatan_pekerjaan)",
                    'iss', [$b['id_kendaraan'], $b['tanggal'], $catatan]);
        }

        // 7. Otomatis perbarui laporan bulanan (Rekap)
        update_rekap($conn, substr($b['tanggal'], 0, 7));

        return [true, 'Status diubah menjadi "'.$ke.'".'];
    } finally {
        // Buka kembali kunci database (wajib, agar sistem tidak hang)
        lepas_kunci($conn);
    }
}

/**
 * Fungsi: Mencari daftar pesanan dengan filter dinamis dan pagination.
 * Penjelasan: Digunakan di halaman "Daftar Booking" admin.
 */
function cari_pesanan($conn, $f, $limit = 20, $offset = 0){
    $w = ['1=1']; $t = ''; $v = [];
    
    // Filter berdasarkan Status
    if(($f['status'] ?? '') !== '' && isset(status_label()[$f['status']])){ 
        $w[] = 'b.status = ?'; $t .= 's'; $v[] = $f['status']; 
    }
    // Filter berdasarkan Tanggal Mulai
    if(!empty($f['dari']) && tanggal_valid($f['dari']))     { $w[] = 'b.tanggal >= ?'; $t .= 's'; $v[] = $f['dari']; }
    // Filter berdasarkan Tanggal Selesai
    if(!empty($f['sampai']) && tanggal_valid($f['sampai'])) { $w[] = 'b.tanggal <= ?'; $t .= 's'; $v[] = $f['sampai']; }
    
    // Filter berdasarkan Pencarian (Nama, Plat, atau WA)
    $q = trim($f['q'] ?? '');
    if($q !== ''){
        $esc = addcslashes($q, '%_\\');
        $w[] = "(p.nama LIKE ? OR k.nomor_polisi LIKE ? OR p.nomor_whatsapp LIKE ?)";
        $t .= 'sss'; array_push($v, "%$esc%", "%$esc%", "%$esc%");
    }
    
    $where = implode(' AND ', $w);
    
    // Hitung total data (untuk pagination)
    $total = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE $where", $t, $v)['n'];
        
    // Ambil datanya
    $rows = db_all($conn, "SELECT b.*, p.nama, p.nomor_whatsapp, k.nomor_polisi, k.tipe 
        FROM booking_servis b
        JOIN pelanggan p ON b.id_pelanggan=p.id_pelanggan
        JOIN kendaraan k ON b.id_kendaraan=k.id_kendaraan
        WHERE $where ORDER BY b.waktu_pencatatan DESC LIMIT ? OFFSET ?",
        $t.'ii', array_merge($v, [$limit, $offset]));
        
    return [$rows, $total];
}

/**
 * Fungsi: Menghitung slot yang sudah terpakai secara aktual.
 * Penjelasan: Menghindari bug "ghost booking" (kapasitas penuh padahal kosong).
 */
function hitung_terpakai_slot($conn, $tgl){
    return (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis 
                               WHERE tanggal=? AND status IN ('Disetujui','Sedang Dikerjakan','Selesai')",
                       's', [$tgl])['n'];
}

/**
 * Fungsi: Mengambil riwayat servis kendaraan berdasarkan plat nomor.
 * Penjelasan: Menggunakan LEFT JOIN untuk mendapatkan id_booking agar bisa
 * diklik menuju halaman detail.
 */
function riwayat_plat($conn, $plat){
    $n = normal_plat($plat);
    if($n === '') return [];
    
    return db_all($conn, "SELECT r.*, k.nomor_polisi, k.tipe, p.nama, b.id_booking 
                          FROM riwayat_servis r
                          JOIN kendaraan k ON r.id_kendaraan=k.id_kendaraan
                          JOIN pelanggan p ON k.id_pelanggan=p.id_pelanggan
                          LEFT JOIN booking_servis b ON r.id_kendaraan = b.id_kendaraan 
                                                     AND r.tanggal = b.tanggal 
                                                     AND b.status = 'Selesai'
                          WHERE k.nomor_polisi = ?
                          ORDER BY r.tanggal DESC", 's', [$n]);
}

/**
 * Fungsi: Menampilkan nomor WhatsApp dengan awalan 0.
 */
function wa_tampil($n){ return strpos((string)$n, '62') === 0 ? '0'.substr($n, 2) : (string)$n; }

/**
 * Fungsi: Menyusun pesan WhatsApp otomatis berdasarkan status pesanan.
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

/**
 * Fungsi: Membuat link WA untuk pelanggan.
 */
function link_wa_pelanggan($p){
    $n = wa_nomor($p['nomor_whatsapp']);
    return $n === '' ? '' : wa_link($n, pesan_admin($p));
}

/**
 * Fungsi: Mengambil daftar booking pada tanggal tertentu (Untuk kalender admin).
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
 * Fungsi: Menyimpan pengaturan kapasitas slot harian oleh admin.
 */
function simpan_slot($conn, $tgl, $kap, $tutup, $alasan){
    if(!tanggal_valid($tgl)) return [false, 'Tanggal tidak valid.'];
    
    // Batasi kapasitas maksimal 30 dan minimal 0
    $kap = max(0, min(30, (int)$kap));

    // Cek aktual terpakai untuk mencegah ghost booking
    $terpakai = hitung_terpakai_slot($conn, $tgl);
    if(!$tutup && $kap < $terpakai){
        return [false, 'Kapasitas tidak boleh kurang dari unit terpakai ('.$terpakai.').'];
    }

    // Tentukan pengaturan (TUTUP atau catatan)
    $pengaturan = null;
    if($tutup) $pengaturan = 'TUTUP';
    elseif(trim($alasan) !== '') $pengaturan = substr(trim($alasan), 0, 100);

    // Hitung sisa ketersediaan baru
    $ketersediaanBaru = $tutup ? 0 : max(0, $kap - $terpakai);

    // Simpan/Update ke database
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
 * Fungsi: Membuat tampilan kalender khusus admin.
 * Penjelasan: Menampilkan angka terpakai/kapasitas di setiap tanggal.
 */
function kalender_admin($conn, $bulan, $sel){
    $bulan = bulan_valid($bulan);
    $awal  = $bulan.'-01';
    $akhir = $bulan.'-'.date('t', strtotime($awal));
    $info = [];
    
    // Ambil info slot setiap hari di bulan tersebut
    for($t = strtotime($awal); $t <= strtotime($akhir); $t = strtotime('+1 day', $t)){
        $info[date('Y-m-d', $t)] = slot_hari($conn, date('Y-m-d', $t));
    }
    
    $nm = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $nav = function($b){ return e('kalender.php?bulan='.$b); };
    
    // Bangun HTML kalender
    $h  = '<div class="kal"><div class="kal-h"><a href="'.$nav(date('Y-m', strtotime($awal.' -1 month'))).'">‹</a><b>'.
          $nm[(int)date('n', strtotime($awal)) - 1].' '.date('Y', strtotime($awal)).'</b><a href="'.
          $nav(date('Y-m', strtotime($awal.' +1 month'))).'">›</a></div><div class="kal-g">';
    foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $x) $h .= '<i>'.$x.'</i>';
    $h .= str_repeat('<span></span>', (int)date('w', strtotime($awal)));
    
    foreach($info as $d => $i){
        $terpakai = hitung_terpakai_slot($conn, $d);
        
        // Tentukan warna dan label berdasarkan status slot
        if($i['tutup'])                       { $c = 'k-shut'; $l = 'Tutup'; }
        elseif($terpakai >= $i['kapasitas'])  { $c = 'k-full'; $l = $terpakai.'/'.$i['kapasitas']; }
        else                                  { $c = 'k-ok';   $l = $terpakai.'/'.$i['kapasitas']; }
        
        // Tandai jika tanggal ini sedang dipilih atau hari ini
        if($d === $sel) $c .= ' k-sel';
        if($d === date('Y-m-d')) $c .= ' k-today';
        
        // Cetak kotak tanggal
        $h .= '<a class="'.$c.'" href="'.e('kalender.php?bulan='.$bulan.'&tgl='.$d).'">'.(int)substr($d, 8, 2).'<small>'.$l.'</small></a>';
    }
    return $h.'</div></div>';
}