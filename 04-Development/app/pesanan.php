<?php
/* PESANAN: Logika Simpan Booking + Batasan Aktif */

function status_label(){
    return [
        'Pending' => 'Pending (Menunggu)', 'Disetujui' => 'Disetujui', 
        'Sedang Dikerjakan' => 'Sedang Dikerjakan', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'
    ];
}

function tipe_mobil_daftar(){
    return ['Honda Civic Genio','Honda Civic Ferio','Honda Civic Vti','Honda Civic FD','Honda Civic FB','Honda Civic Turbo','Honda Civic (lainnya)'];
}

/** Cek apakah pesanan boleh dibatalkan/diubah. Hanya saat Pending/Disetujui dan belum lewat tanggal. */
function bisa_diubah($p){
    return in_array($p['status'], ['Pending', 'Disetujui'], true) 
        && $p['tanggal'] >= date('Y-m-d');
}

function ambil_pesanan($conn, $id_booking, $id_akun){
    $sql = "SELECT b.*, k.nomor_polisi AS plat, k.tipe AS tipe_mobil, p.nama, p.nomor_whatsapp AS no_wa 
            FROM booking_servis b
            JOIN pelanggan p ON b.id_pelanggan = p.id_pelanggan
            JOIN kendaraan k ON b.id_kendaraan = k.id_kendaraan
            WHERE b.id_booking=? AND p.id_akun=?";
    return db_one($conn, $sql, 'ii', [(int)$id_booking, (int)$id_akun]);
}

function buat_pesanan($conn, $id_akun, $in){
    // 1. Kunci database sementara agar tidak terjadi bentrok antar pelanggan
    kunci_pesanan($conn);
    
    try {
        // 2. Cek apakah slot pada tanggal tersebut masih tersedia
        $i = slot_hari($conn, $in['tanggal']);
        if($i['tutup'])     return [false, 'Maaf, bengkel tutup pada tanggal tersebut.'];
        if($i['sisa'] <= 0) return [false, 'Maaf, slot tanggal tersebut sudah penuh.'];

        // 3. Validasi identitas: Pastikan akun yang login terhubung dengan data pelanggan
        $pel = db_one($conn, "SELECT id_pelanggan FROM pelanggan WHERE id_akun=?", 'i', [$id_akun]);
        if(!$pel) return [false, 'Data pelanggan tidak ditemukan. Harap login ulang.'];
        $id_pelanggan = $pel['id_pelanggan'];

        // 4. Aturan: Cek batas maksimal 2 pesanan aktif per pelanggan
        $hari_ini = date('Y-m-d');
        $aktif = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis 
                                     WHERE id_pelanggan=? 
                                     AND status IN ('Pending','Disetujui','Sedang Dikerjakan')
                                     AND tanggal >= ?", 
                             'is', [$id_pelanggan, $hari_ini])['n'];
                             
        if($aktif >= 2) return [false, 'Anda sudah memiliki 2 pesanan aktif. Selesaikan atau batalkan salah satunya dulu.'];

        // 5. Normalisasi plat nomor (huruf besar, tanpa spasi) dan cek kendaraan
        $plat_normal = preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($in['plat'])));
        $ken = db_one($conn, "SELECT id_kendaraan FROM kendaraan WHERE nomor_polisi=?", 's', [$plat_normal]);
        
        // Jika mobil belum terdaftar, buat data kendaraan baru
        if(!$ken) {
            db_exec($conn, "INSERT INTO kendaraan (id_pelanggan, nomor_polisi, tipe) VALUES (?, ?, ?)", 
                    'iss', [$id_pelanggan, $plat_normal, $in['tipe_mobil']]);
            $id_kendaraan = mysqli_insert_id($conn);
        } else {
            // Jika mobil sudah ada, gunakan ID kendaraan yang lama
            $id_kendaraan = $ken['id_kendaraan'];
        }

        // 6. Simpan transaksi booking ke database dengan status awal 'Pending'
        db_exec($conn, "INSERT INTO booking_servis (id_pelanggan, id_kendaraan, tanggal, keluhan, status) 
                        VALUES (?, ?, ?, ?, 'Pending')",
                'iiss', [$id_pelanggan, $id_kendaraan, $in['tanggal'], $in['keluhan']]);
        $id_booking = mysqli_insert_id($conn);
        
        // 7. Perbarui nomor WhatsApp pelanggan (jika ada perubahan inputan)
        db_exec($conn, "UPDATE pelanggan SET nomor_whatsapp=? WHERE id_pelanggan=?", 'si', [wa_nomor($in['no_wa']), $id_pelanggan]);
        
        // 8. Kembalikan status berhasil beserta ID booking yang baru dibuat
        return [true, $id_booking];
        
    } finally {
        // 9. Buka kembali kunci database (wajib, agar sistem tidak macet jika terjadi error)
        lepas_kunci($conn);
    }
}
/** Batalkan pesanan (hanya jika status masih Pending atau Disetujui) */
function batalkan_pesanan($conn, $p){
    if(!bisa_diubah($p)) return false;
    kunci_pesanan($conn);
    try {
        // Jika sudah Disetujui, kuota sudah dipotong admin → kembalikan
        if($p['status'] === 'Disetujui'){
            db_exec($conn, "UPDATE slot_kapasitas SET ketersediaan = ketersediaan + 1 WHERE tanggal_periode = ?", 's', [$p['tanggal']]);
        }
        db_exec($conn, "UPDATE booking_servis SET status='Dibatalkan' WHERE id_booking=?", 'i', [(int)$p['id_booking']]);
            update_rekap($conn, substr($p['tanggal'], 0, 7));
        return true;
    } finally {
        lepas_kunci($conn);
    }
}

function pesan_konfirmasi($p){
    return "Halo KRANJI AUTO TUNNING, saya ingin mengonfirmasi pesanan #{$p['id_booking']}.\n".
           "Nama: {$p['nama']}\nTanggal: ".tgl_indo($p['tanggal'])."\n".
           "Mobil: {$p['tipe_mobil']} ({$p['plat']})\nKeluhan: {$p['keluhan']}";
}
function pesan_tanya($p){
    return "Halo KRANJI AUTO TUNNING, saya ingin bertanya tentang pesanan #{$p['id_booking']} (".tgl_indo($p['tanggal']).").";
}
