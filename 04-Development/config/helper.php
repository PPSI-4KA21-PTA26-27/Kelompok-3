<?php
/* =========================================================
   HELPER UMUM – dimuat otomatis lewat config/koneksi.php
   ========================================================= */

/** Escape output HTML. Bungkus SEMUA data dinamis yang ditampilkan dengan e() */
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function panjang($s){
    $s = (string)$s;
    return function_exists('mb_strlen') ? mb_strlen($s, 'UTF-8') : (int)preg_match_all('/./us', $s);
}
function redirect($path){ header("Location: $path"); exit; }

/* ---------- Query aman (prepared statement) ----------
   Contoh: db_all($conn, "SELECT * FROM pesanan WHERE user_id=?", "i", [$id]);
   Tipe: i = angka, s = teks                                            */
function db_all($conn, $sql, $types = '', $params = []){
    $st = mysqli_prepare($conn, $sql);
    if($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    $res  = mysqli_stmt_get_result($st);
    $rows = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($st);
    return $rows;
}
function db_one($conn, $sql, $types = '', $params = []){
    $rows = db_all($conn, $sql, $types, $params);
    return $rows[0] ?? null;
}
/** INSERT/UPDATE/DELETE. Mengembalikan jumlah baris terpengaruh. */
function db_exec($conn, $sql, $types = '', $params = []){
    $st = mysqli_prepare($conn, $sql);
    if($types !== '') mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    $n = mysqli_stmt_affected_rows($st);
    mysqli_stmt_close($st);
    return $n;
}

/* ---------- Keamanan form ---------- */
function csrf_token(){
    if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(){ return '<input type="hidden" name="_csrf" value="'.e(csrf_token()).'">'; }
function csrf_wajib(){
    $t = $_POST['_csrf'] ?? '';
    if(!is_string($t) || $t === '' || !hash_equals($_SESSION['csrf'] ?? '', $t)){
        http_response_code(419);
        exit('Sesi tidak valid. Kembali, muat ulang halaman, lalu coba lagi.');
    }
}
function wajib_post(){
    if($_SERVER['REQUEST_METHOD'] !== 'POST'){ http_response_code(405); exit('Metode tidak diizinkan.'); }
}

/** Token sekali pakai: mencegah form terkirim dua kali (klik ganda / tekan Enter berulang). */
function form_token(){
    $_SESSION['ft'] = $_SESSION['ft'] ?? [];
    $t = bin2hex(random_bytes(16));
    $_SESSION['ft'][$t] = time();
    if(count($_SESSION['ft']) > 20) array_shift($_SESSION['ft']);
    return $t;
}
function form_token_pakai($t){
    if(is_string($t) && isset($_SESSION['ft'][$t])){ unset($_SESSION['ft'][$t]); return true; }
    return false;
}

/* ---------- Akun & akses ---------- */
function user(){ return $_SESSION['user'] ?? null; }

/** Wajib login. $next = halaman tujuan setelah login (hanya nama file .php + query sederhana). */
function wajib_login($next = ''){
    if(user()) return;
    if(preg_match('/^[a-z_]+\.php(\?[A-Za-z0-9=&_-]*)?$/', $next)) $_SESSION['setelah_login'] = $next;
    redirect('auth/login.php');
}
function wajib_admin($ke = '../home.php'){
    if(!user() || (user()['role'] ?? '') !== 'admin') redirect($ke);
}

/* ---------- Pesan sekali tampil ---------- */
function flash($pesan, $tipe = 'ok'){ $_SESSION['flash'] = [$tipe, $pesan]; }
function flash_tampil(){
    if(empty($_SESSION['flash'])) return '';
    [$t, $m] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="flash '.($t === 'ok' ? 'ok' : 'err').'">'.e($m).'</div>';
}

/* ---------- Tanggal ---------- */
function tanggal_valid($s){
    $d = DateTime::createFromFormat('Y-m-d', (string)$s);
    return $d && $d->format('Y-m-d') === $s;
}
function bulan_valid($s){ return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string)$s) ? $s : date('Y-m'); }
function tgl_indo($ymd){
    if(!tanggal_valid($ymd)) return '-';
    $b = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($ymd);
    return date('j', $t).' '.$b[(int)date('n', $t) - 1].' '.date('Y', $t);
}
function jam_indo($hms){ return str_replace(':', '.', substr((string)$hms, 0, 5)); }

/* ---------- WhatsApp ---------- */
/** Ubah ke format 62xxxxxxxxxx. Hasil '' jika bukan nomor seluler Indonesia yang valid. */
function wa_nomor($hp){
    $n = preg_replace('/\D+/', '', (string)$hp);
    if($n === '') return '';
    if(strpos($n, '62') === 0){ }
    elseif(strpos($n, '0') === 0){ $n = '62' . substr($n, 1); }
    elseif(strpos($n, '8') === 0){ $n = '62' . $n; }
    else return '';
    return preg_match('/^628\d{8,12}$/', $n) ? $n : '';
}
function wa_link($nomor, $pesan){ return 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan); }

/* ---------- Pembatas percobaan login (Berbasis SESSION) ---------- */
function login_terblokir($conn, $email){
    $email = strtolower(trim($email));
    $data  = $_SESSION['login_attempt'][$email] ?? ['count' => 0, 'until' => 0];
    if ($data['until'] > time()) {
        return true;   // masih terkunci
    }
    return false;
}

function login_gagal($conn, $email){
    $email = strtolower(trim($email));
    $data  = $_SESSION['login_attempt'][$email] ?? ['count' => 0, 'until' => 0];
    $data['count']++;
    // Jika gagal 5 kali, kunci selama 15 menit
    if ($data['count'] >= 5) {
        $data['until'] = time() + (15 * 60);
        $data['count'] = 0;
    }
    $_SESSION['login_attempt'][$email] = $data;
}

function login_bersih($conn, $email){
    $email = strtolower(trim($email));
    unset($_SESSION['login_attempt'][$email]);
}