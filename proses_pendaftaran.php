<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: form.php'); exit; }
require __DIR__ . '/config/koneksi.php';
$fields = ['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'];
$data = []; foreach ($fields as $field) { $data[$field] = trim((string)($_POST[$field] ?? '')); }
$errors = [];
if ($data['nama_lengkap'] === '' || mb_strlen($data['nama_lengkap']) > 100) $errors['nama_lengkap'] = 'Nama wajib diisi dan maksimal 100 karakter.';
if (!preg_match('/^\d{10}$/', $data['nisn'])) $errors['nisn'] = 'NISN harus tepat 10 digit angka.';
if ($data['tempat_lahir'] === '' || mb_strlen($data['tempat_lahir']) > 50) $errors['tempat_lahir'] = 'Tempat lahir wajib diisi (maksimal 50 karakter).';
$date = DateTime::createFromFormat('!Y-m-d', $data['tanggal_lahir']);
if (!$date || $date->format('Y-m-d') !== $data['tanggal_lahir'] || $data['tanggal_lahir'] > date('Y-m-d')) $errors['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
if (!in_array($data['jenis_kelamin'], ['Laki-laki','Perempuan'], true)) $errors['jenis_kelamin'] = 'Pilih jenis kelamin yang tersedia.';
if ($data['alamat'] === '') $errors['alamat'] = 'Alamat wajib diisi.';
if ($data['asal_sekolah'] === '' || mb_strlen($data['asal_sekolah']) > 100) $errors['asal_sekolah'] = 'Asal sekolah wajib diisi (maksimal 100 karakter).';
if (!preg_match('/^\d{1,15}$/', $data['no_hp'])) $errors['no_hp'] = 'Nomor HP harus 1–15 digit angka.';
if (!in_array($data['jurusan'], ['RPL','TKJ'], true)) $errors['jurusan'] = 'Pilih jurusan yang tersedia.';
if ($errors) { $_SESSION['form_errors']=$errors; $_SESSION['form_old']=$data; header('Location: form.php'); exit; }
try {
    $check = $koneksi->prepare('SELECT id FROM pendaftaran WHERE nisn = ? LIMIT 1');
    $check->bind_param('s', $data['nisn']); $check->execute();
    if ($check->get_result()->num_rows > 0) { $_SESSION['form_errors']=['nisn'=>'NISN sudah digunakan untuk pendaftaran.']; $_SESSION['form_old']=$data; header('Location: form.php'); exit; }
    $stmt = $koneksi->prepare('INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssssss', $data['nama_lengkap'], $data['nisn'], $data['tempat_lahir'], $data['tanggal_lahir'], $data['jenis_kelamin'], $data['alamat'], $data['asal_sekolah'], $data['no_hp'], $data['jurusan']);
    $stmt->execute();
    // ID hasil hanya diberikan setelah insert sukses; halaman hasil tetap membaca data dari database.
    header('Location: hasil.php?id=' . $koneksi->insert_id); exit;
} catch (mysqli_sql_exception $e) {
    error_log('Pendaftaran PPDB gagal: ' . $e->getMessage());
    if ((int)$e->getCode() === 1062) { $_SESSION['form_errors']=['nisn'=>'NISN sudah digunakan untuk pendaftaran.']; $_SESSION['form_old']=$data; header('Location: form.php'); exit; }
    http_response_code(500); $message = 'Pendaftaran belum dapat diproses. Silakan coba kembali.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Pendaftaran gagal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"></head><body><main class="container py-5"><div class="result-card mx-auto text-center"><i class="bi bi-exclamation-circle text-danger result-icon"></i><h1 class="h3">Pendaftaran belum berhasil</h1><p class="text-secondary"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p><a href="form.php" class="btn btn-primary rounded-pill">Kembali ke formulir</a></div></main></body></html>
