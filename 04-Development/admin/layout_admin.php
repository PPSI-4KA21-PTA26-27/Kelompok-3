<?php
function admin_atas($judul, $aktif){
    global $conn;
    $u = user();
    $is_owner = ($u['role'] === 'owner');
    
    if($is_owner){
        $menu = [['rekap.php', 'Rekap', 'rekap']];
    } else {
        $n = (int)db_one($conn, "SELECT COUNT(*) AS n FROM booking_servis WHERE status='Pending'")['n'];
        $menu = [
        ['index.php', 'Ringkasan', 'ringkasan'],
        ['kelola_booking.php', 'Daftar Booking'.($n ? ' <span class="bd">'.$n.'</span>' : ''), 'booking'],
        ['kalender.php', 'Kalender dan Slot', 'kalender'], 
        ['status_servis.php', 'Status Servis', 'status_servis'], 
        ['plat.php', 'Riwayat Plat', 'plat'],
        ['rekap.php', 'Rekap', 'rekap'],
            ];
    }
    
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'.
         '<meta name="viewport" content="width=device-width, initial-scale=1">'.
         '<meta name="robots" content="noindex"><title>'.e($judul).' - Admin KRANJI</title>'.
         '<link rel="stylesheet" href="../assets/user.css"><link rel="stylesheet" href="../assets/admin.css"></head><body>'.
         '<div class="app"><nav class="side"><h1>KRANJI '.($is_owner ? 'OWNER' : 'ADMIN').'</h1>';
    foreach($menu as $m) echo '<a href="'.$m[0].'" class="'.($m[2] === $aktif ? 'on' : '').'">'.$m[1].'</a>';
    echo '<a href="../home.php" class="bawah-menu">Website</a><a href="../auth/logout.php">Logout</a></nav>'.
         '<main class="konten"><div class="baris"><span class="mut">Halo, '.e($u['nama']).'</span></div>'.
         '<h1 class="judul">'.e($judul).'</h1>'.flash_tampil();
}
function admin_bawah(){ echo '</main></div></body></html>'; }

function kartu_pesanan($p, $kembali){
    $wa = link_wa_pelanggan($p);
    $h = '<div class="card"><div class="baris"><b>#'.e($p['id_booking']).'</b>'.pill($p['status']).'</div>'.
         '<div class="mut">'.e(tgl_indo($p['tanggal'])).' • '.e($p['tipe']).' • '.e($p['nomor_polisi']).'</div>'.
         '<div style="margin:4px 0"><b>'.e($p['nama']).'</b> <span class="mut">WA '.e(wa_tampil($p['nomor_whatsapp'])).'</span></div>'.
         '<a class="btn abu" href="kelola_detail.php?id='.(int)$p['id_booking'].'">Detail</a>';
    if($p['status'] === 'Pending'){
        $h .= '<form method="post" action="aksi.php" class="inl" onsubmit="return confirm(\'Konfirmasi pesanan ini?\')">'.
              csrf_field().'<input type="hidden" name="id" value="'.(int)$p['id_booking'].'">'.
              '<input type="hidden" name="ke" value="Disetujui">'.
              '<input type="hidden" name="kembali" value="'.$kembali.'">'.
              '<button class="btn" type="submit">Konfirmasi</button></form>';
    }
    if($wa !== '') $h .= '<a class="btn wa" target="_blank" rel="noreferrer" href="'.e($wa).'">Chat WA</a>';
    return $h.'</div>';
}