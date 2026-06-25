<?php

// =====================================================
// KONFIGURASI WEBSITE
// =====================================================

// Base URL Project
define('BASEURL', 'http://localhost/dejavu-fixed/public');

// Nama Website
define('SITE_NAME', 'Dejavu Milkshake');

// Timezone Indonesia
date_default_timezone_set('Asia/Jakarta');


// =====================================================
// KONFIGURASI DATABASE
// =====================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'dejavu_milkshake');
define('DB_USER', 'root');
define('DB_PASS', '');


// =====================================================
// KONFIGURASI SESSION
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// =====================================================
// KONFIGURASI ERROR REPORTING
// =====================================================

// Aktif saat development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Jika website sudah online,
// ubah menjadi:
//
// error_reporting(0);
// ini_set('display_errors', 0);


// =====================================================
// KONFIGURASI UPLOAD FILE
// =====================================================

define('UPLOAD_PATH', dirname(__DIR__) . '/public/uploads/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2 MB


// =====================================================
// FORMAT TANGGAL
// =====================================================

define('DATE_FORMAT', 'd-m-Y');
define('DATETIME_FORMAT', 'd-m-Y H:i:s');


// =====================================================
// ROLE USER
// =====================================================

define('ROLE_ADMIN', 'admin');
define('ROLE_USER', 'user');

?>