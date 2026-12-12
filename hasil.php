<?php
require __DIR__ . '/config/koneksi.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); $row = null; }
else {
    $stmt = $koneksi->prepare('SELECT nama_lengkap, nisn, jurusan, tanggal_daftar FROM pendaftaran WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
    if (!$row) http_response_code(404);
}
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Hasil Pendaftaran | PPDB SMK PGRI 2</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/css/style.css"></head><body class="form-page"><main class="container py-5"><div class="result-card mx-auto text-center"><i class="bi bi-check-circle-fill text-success result-icon"></i><?php if($row): ?><h1 class="h2 fw-bold">Pendaftaran Berhasil!</h1><p class="text-secondary">Data pendaftaranmu berhasil tersimpan di database MySQL.</p><div class="result-details text-start"><div><span>Nama lengkap</span><strong><?= h($row['nama_lengkap']) ?></strong></div><div><span>NISN</span><strong><?= h($row['nisn']) ?></strong></div><div><span>Pilihan jurusan</span><strong><?= h($row['jurusan']) ?></strong></div><div><span>Tanggal pendaftaran</span><strong><?= h(date('d-m-Y H:i', strtotime($row['tanggal_daftar']))) ?></strong></div></div><?php else: ?><h1 class="h2 fw-bold">Data pendaftaran tidak ditemukan</h1><p class="text-secondary">Halaman hasil hanya tersedia setelah pendaftaran berhasil disimpan.</p><?php endif; ?><a href="index.php" class="btn btn-primary rounded-pill px-4 mt-4"><i class="bi bi-house me-1"></i>Kembali ke halaman utama</a></div></main></body></html>
