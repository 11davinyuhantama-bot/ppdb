<?php
// Koneksi standar XAMPP. Jangan tampilkan detail koneksi kepada pengunjung.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = new mysqli('localhost', 'root', '', 'db_ppdb');
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Koneksi PPDB gagal: ' . $e->getMessage());
    http_response_code(503);
    exit('Layanan pendaftaran sedang tidak tersedia. Pastikan MySQL aktif dan database sudah diimpor.');
}
?>
