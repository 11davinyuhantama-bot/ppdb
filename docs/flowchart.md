# Flowchart Pendaftaran PPDB

```mermaid
flowchart TD
  A([Mulai]) --> B[/Buka halaman utama/]
  B --> C[/Pilih daftar dan isi formulir/]
  C --> D[Validasi data di browser dan server]
  D --> E{Semua data valid?}
  E -- Tidak --> F[/Tampilkan error dan kembali ke formulir/]
  F --> C
  E -- Ya --> G[/Tampilkan ringkasan konfirmasi/]
  G --> H{Calon siswa setuju?}
  H -- Tidak --> C
  H -- Ya --> I[Periksa NISN dan simpan dengan prepared statement]
  I --> J{Database berhasil menyimpan?}
  J -- Tidak --> K[/Tampilkan pesan gagal atau NISN duplikat/]
  K --> C
  J -- Ya --> L[/Tampilkan hasil dari data tersimpan/]
  L --> M([Selesai])
```

Bentuk yang digunakan: terminator `([ ])`, input/output `[/ /]`, proses `[ ]`, keputusan `{ }`, dan panah sebagai flowline.
