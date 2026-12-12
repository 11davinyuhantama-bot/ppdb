# Activity Diagram

```mermaid
flowchart TD
  A([Mulai]) --> B[Membuka halaman utama]
  B --> C[Memilih Daftar]
  C --> D[Mengisi formulir]
  D --> E{Data valid?}
  E -- Tidak --> D
  E -- Ya --> F[Tampilkan konfirmasi data]
  F --> G{Setuju mengirim?}
  G -- Tidak / Perbaiki --> D
  G -- Ya --> H[Simpan ke database]
  H --> I{Penyimpanan berhasil?}
  I -- Tidak --> J[Tampilkan pesan gagal]
  J --> D
  I -- Ya --> K[Tampilkan hasil pendaftaran]
  K --> L([Selesai])
```
