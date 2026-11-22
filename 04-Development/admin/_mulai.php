<?php
// Dimuat di baris pertama SETIAP halaman admin: koneksi, logika admin, dan kerangka halaman.
include __DIR__ . "/../config/koneksi.php";
require $ROOT . "/app/admin.php";
require __DIR__ . "/layout_admin.php";